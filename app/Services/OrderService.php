<?php

namespace App\Services;

use App\Exceptions\CheckoutRejected;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** Places orders from the storefront and moves them through their statuses. */
class OrderService
{
    public function __construct(private StoreSettings $settings) {}

    /**
     * Turn a checkout into an order. Only product slugs, pack weights and quantities are taken from
     * the customer: every price, charge and limit comes from the database and store settings.
     *
     * @param  array{key: string, pay?: string, user_id?: ?int, name: string, phone: string, email?: ?string, address: string, pincode: string, notes?: ?string, items: list<array{id: string, w: int, q: int}>}  $data
     * @return array{0: Order, 1: bool} the order, and whether it was created by this call
     */
    public function place(array $data): array
    {
        if ($existing = $this->findByKey($data['key'])) {
            return [$existing, false];
        }

        $store = $this->settings->all();
        $pincode = $data['pincode'];
        if (! $this->settings->isServiceable($pincode)) {
            throw new CheckoutRejected('pincode');
        }

        try {
            $order = DB::transaction(function () use ($data, $store, $pincode) {
                // A request with the same key may have finished while this one waited for the locks.
                if ($existing = $this->findByKey($data['key'])) {
                    return $existing;
                }

                $wanted = $this->mergeLines($data['items']);
                $products = Product::query()
                    ->with('category:id,is_active')
                    ->whereIn('slug', $wanted->pluck('id')->unique())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('slug');

                $lines = $this->priceLines($wanted, $products);
                $subtotal = $lines->sum('line_total');
                if ($subtotal < $store['min_order']) {
                    throw new CheckoutRejected('min_order', ['min' => (int) $store['min_order'], 'subtotal' => $subtotal]);
                }
                $delivery = $this->settings->deliveryChargeFor($pincode);

                $order = Order::query()->create([
                    'user_id' => $data['user_id'] ?? null,
                    'number' => $this->newNumber(),
                    'idempotency_key' => $data['key'],
                    'status' => 'new',
                    'customer_name' => $data['name'],
                    'customer_phone' => $data['phone'],
                    'customer_email' => $data['email'] ?? null,
                    'address' => $data['address'],
                    'pincode' => $pincode,
                    'notes' => $data['notes'] ?? null,
                    'payment_method' => $data['pay'] ?? 'cod',
                    'payment_status' => 'pending',
                    'locale' => app()->getLocale(),
                    'subtotal' => $subtotal,
                    'delivery_charge' => $delivery,
                    'total' => $subtotal + $delivery,
                ]);
                $order->items()->createMany($lines->all());
                $this->takeStock($lines, $products);

                return $order;
            });
        } catch (UniqueConstraintViolationException $e) {
            // Two submits with one key raced past the checks; the other one won.
            $order = $this->findByKey($data['key']) ?? throw $e;

            return [$order->load('items'), false];
        }

        return [$order->load('items'), $order->wasRecentlyCreated];
    }

    /** Change the status. Cancelling puts the packs back in stock, only ever once per order. */
    public function changeStatus(Order $order, string $status): Order
    {
        return DB::transaction(function () use ($order, $status) {
            $order = Order::query()->with('items')->lockForUpdate()->findOrFail($order->id);
            if ($order->isCancelled() || $order->status === $status) {
                return $order;
            }

            $order->status = $status;
            if ($status === 'cancelled' && ! $order->restocked_at) {
                $this->returnStock($order);
                $order->restocked_at = now();
            }
            $order->save();

            return $order;
        });
    }

    private function findByKey(string $key): ?Order
    {
        return Order::query()->with('items')->where('idempotency_key', $key)->first();
    }

    /** Same product and pack sent twice counts as one line. */
    private function mergeLines(array $items): Collection
    {
        return collect($items)
            ->groupBy(fn (array $i) => $i['id'].'|'.$i['w'])
            ->map(fn (Collection $g) => ['id' => $g[0]['id'], 'w' => (int) $g[0]['w'], 'q' => (int) $g->sum('q')])
            ->values();
    }

    /** @param Collection<string, Product> $products */
    private function priceLines(Collection $wanted, Collection $products): Collection
    {
        $gone = $wanted->filter(function (array $line) use ($products) {
            $p = $products->get($line['id']);

            return ! $p || ! $p->is_active || ! $p->category?->is_active || ! in_array($line['w'], $p->weights, true);
        });
        if ($gone->isNotEmpty()) {
            throw new CheckoutRejected('unavailable', ['items' => $gone->map(fn ($l) => ['id' => $l['id'], 'w' => $l['w']])->values()->all()]);
        }

        $short = $wanted->filter(fn (array $l) => $products[$l['id']]->stockFor($l['w']) < $l['q']);
        if ($short->isNotEmpty()) {
            throw new CheckoutRejected('stock', ['items' => $short->map(fn ($l) => [
                'id' => $l['id'], 'w' => $l['w'], 'max' => $products[$l['id']]->stockFor($l['w']),
            ])->values()->all()]);
        }

        return $wanted->map(function (array $l) use ($products) {
            $p = $products[$l['id']];
            $unit = $p->packPrice($l['w']);

            return [
                'product_id' => $p->id,
                'product_slug' => $p->slug,
                'product_name' => $p->name_en,
                'weight' => $l['w'],
                'unit_price' => $unit,
                'quantity' => $l['q'],
                'line_total' => $unit * $l['q'],
            ];
        });
    }

    /** @param Collection<string, Product> $products */
    private function takeStock(Collection $lines, Collection $products): void
    {
        foreach ($lines->groupBy('product_slug') as $slug => $productLines) {
            $product = $products[$slug];
            $stock = $product->stock;
            foreach ($productLines as $line) {
                $stock[$line['weight']] = $product->stockFor($line['weight']) - $line['quantity'];
            }
            $product->stock = $stock;
            $product->save();
        }
    }

    private function returnStock(Order $order): void
    {
        $products = Product::query()
            ->whereIn('id', $order->items->pluck('product_id')->filter())
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($order->items as $item) {
            $product = $products->get($item->product_id);
            if (! $product) {
                continue; // product was deleted since; nothing to put back
            }
            $stock = $product->stock;
            $stock[$item->weight] = $product->stockFor($item->weight) + $item->quantity;
            $product->stock = $stock;
        }
        $products->each(fn (Product $p) => $p->isDirty() && $p->save());
    }

    /** e.g. DN2612094821: date plus four random digits, retried until unused. */
    private function newNumber(): string
    {
        do {
            $number = 'DN'.now()->format('ymd').random_int(1000, 9999);
        } while (Order::query()->where('number', $number)->exists());

        return $number;
    }
}
