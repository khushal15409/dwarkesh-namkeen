<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * The shopping cart: kept in the session for guests and on the customer's account once
 * logged in. Stored as "slug|grams" => packs. Prices always come from the catalogue.
 */
class Cart
{
    public const SESSION_KEY = 'cart';

    public const PINCODE_KEY = 'delivery_pincode';

    public function __construct(private Catalogue $catalogue, private StoreSettings $settings) {}

    /** Add packs, never beyond the stock. Returns the stock limit when it was hit, else null. */
    public function add(Product $product, int $weight, int $qty): ?int
    {
        $lines = $this->read();
        $key = self::key($product->slug, $weight);

        return $this->put($lines, $key, ($lines[$key] ?? 0) + $qty, $product->stockFor($weight));
    }

    /** Set the number of packs (0 removes the line). Returns the stock limit when it was hit, else null. */
    public function update(string $slug, int $weight, int $qty): ?int
    {
        $product = $this->catalogue->product($slug);

        return $this->put($this->read(), self::key($slug, $weight), $qty, $product?->stockFor($weight) ?? 0);
    }

    public function clear(): void
    {
        $this->write([]);
    }

    /** Lines whose product and pack are still sold, priced from the catalogue. */
    public function lines(): Collection
    {
        return collect($this->read())->map(function (int $qty, string $key) {
            [$slug, $weight] = self::split($key);
            $product = $this->catalogue->product($slug);
            if (! $product || ! $product->sells($weight) || $qty < 1) {
                return null;
            }
            $unit = $product->packPrice($weight);

            return ['key' => $key, 'product' => $product, 'weight' => $weight, 'qty' => $qty, 'unit' => $unit, 'total' => $unit * $qty];
        })->filter()->values();
    }

    public function count(): int
    {
        return $this->lines()->sum('qty');
    }

    /** Everything the cart, drawer and checkout show; `serviceable` is null until a pincode is entered. */
    public function totals(): array
    {
        $lines = $this->lines();
        $subtotal = $lines->sum('total');
        $pincode = $this->pincode();
        $serviceable = $pincode !== '' ? $this->settings->isServiceable($pincode) : null;
        $delivery = $lines->isEmpty() ? 0
            : ($serviceable ? $this->settings->deliveryChargeFor($pincode) : (int) $this->settings->get('delivery_charge'));
        $min = (int) $this->settings->get('min_order');

        return [
            'lines' => $lines,
            'count' => $lines->sum('qty'),
            'subtotal' => $subtotal,
            'delivery' => $delivery,
            'total' => $subtotal + $delivery,
            'min' => $min,
            'minOk' => $subtotal >= $min,
            'remaining' => max(0, $min - $subtotal),
            'pincode' => $pincode,
            'serviceable' => $serviceable,
        ];
    }

    /** Lines in the shape OrderService::place() takes. */
    public function orderItems(): array
    {
        return $this->lines()->map(fn (array $l) => ['id' => $l['product']->slug, 'w' => $l['weight'], 'q' => $l['qty']])->all();
    }

    public function pincode(): string
    {
        return (string) (session(self::PINCODE_KEY) ?? $this->customer()?->pincode ?? '');
    }

    public function setPincode(string $pincode): void
    {
        session([self::PINCODE_KEY => $pincode]);
    }

    /** On login: add the guest's packs to the account's cart (stock-capped) and empty the session cart. */
    public function mergeGuestInto(User $user): void
    {
        $guest = session()->pull(self::SESSION_KEY, []);
        $lines = $user->cart ?? [];
        foreach ($guest as $key => $qty) {
            [$slug, $weight] = self::split($key);
            $product = $this->catalogue->product($slug);
            if ($product && $product->sells($weight)) {
                $lines[$key] = min(($lines[$key] ?? 0) + (int) $qty, $product->stockFor($weight));
            }
        }
        $user->forceFill(['cart' => array_filter($lines)])->save();
    }

    private function put(array $lines, string $key, int $want, int $stock): ?int
    {
        $lines[$key] = max(0, min($want, $stock));
        $this->write($lines);

        return $want > $stock ? $stock : null;
    }

    private function read(): array
    {
        $user = $this->customer();

        return $user ? ($user->cart ?? []) : session(self::SESSION_KEY, []);
    }

    private function write(array $lines): void
    {
        $lines = array_filter($lines, fn (int $qty) => $qty > 0);
        if ($user = $this->customer()) {
            $user->forceFill(['cart' => $lines])->save();
        } else {
            session([self::SESSION_KEY => $lines]);
        }
    }

    private function customer(): ?User
    {
        return Auth::guard('web')->user();
    }

    private static function key(string $slug, int $weight): string
    {
        return $slug.'|'.$weight;
    }

    /** @return array{0: string, 1: int} */
    private static function split(string $key): array
    {
        [$slug, $weight] = explode('|', $key, 2) + [1 => '0'];

        return [$slug, (int) $weight];
    }
}
