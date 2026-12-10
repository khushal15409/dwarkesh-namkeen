<?php

namespace App\Services\Admin;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/** Numbers for the admin dashboard over the last N days (shop time), compared with the N days before. */
class DashboardStats
{
    public const RANGES = [7 => '7 days', 30 => '30 days', 90 => '90 days'];

    private CarbonImmutable $from;

    private CarbonImmutable $prevFrom;

    public function __construct(public readonly int $days)
    {
        $today = CarbonImmutable::now(config('admin.timezone'))->startOfDay();
        $this->from = $today->subDays($days - 1);
        $this->prevFrom = $this->from->subDays($days);
    }

    /** Revenue, orders, average order and new customers, each with the change against the previous period (null when there is nothing to compare). */
    public function kpis(): array
    {
        $now = $this->totals($this->from, null);
        $before = $this->totals($this->prevFrom, $this->from);
        $customers = fn ($from, $to) => User::query()->where('created_at', '>=', $from->utc())->when($to, fn ($q) => $q->where('created_at', '<', $to->utc()))->count();

        return [
            'revenue' => [$now['revenue'], $this->change($now['revenue'], $before['revenue'])],
            'orders' => [$now['orders'], $this->change($now['orders'], $before['orders'])],
            'average' => [$now['average'], $this->change($now['average'], $before['average'])],
            'customers' => [$c = $customers($this->from, null), $this->change($c, $customers($this->prevFrom, $this->from))],
        ];
    }

    /** @return list<array{date: CarbonImmutable, revenue: int, orders: int}> one entry per day, oldest first */
    public function daily(): array
    {
        $days = [];
        for ($d = $this->from; $d->lte($this->from->addDays($this->days - 1)); $d = $d->addDay()) {
            $days[$d->toDateString()] = ['date' => $d, 'revenue' => 0, 'orders' => 0];
        }
        $this->sales($this->from, null)->each(function (Order $order) use (&$days) {
            $key = $order->created_at->timezone(config('admin.timezone'))->toDateString();
            if (isset($days[$key])) {
                $days[$key]['revenue'] += $order->total;
                $days[$key]['orders']++;
            }
        });

        return array_values($days);
    }

    /** @return array<string, int> status => order count in the period, every status listed */
    public function statusCounts(): array
    {
        $counts = Order::query()->where('created_at', '>=', $this->from->utc())
            ->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return collect(Order::STATUSES)->map(fn ($label, $status) => (int) ($counts[$status] ?? 0))->all();
    }

    /** @return Collection<int, object{product_name: string, qty: int, revenue: int}> best sellers by packs sold */
    public function topProducts(int $limit = 5): Collection
    {
        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '!=', 'cancelled')
            ->where('orders.created_at', '>=', $this->from->utc())
            ->groupBy('order_items.product_name')
            ->selectRaw('order_items.product_name, sum(order_items.quantity) as qty, sum(order_items.line_total) as revenue')
            ->orderByDesc('qty')->limit($limit)->toBase()->get();
    }

    /** @return Collection<int, Order> */
    public function recentOrders(int $limit = 6): Collection
    {
        return Order::query()->withCount('items')->latest()->limit($limit)->get();
    }

    /** @return Collection<int, array{product: Product, packs: array<int, int>}> live products with a pack at or below the low-stock line */
    public function lowStock(int $limit = 6): Collection
    {
        return Product::query()->where('is_active', true)->ordered()->get()
            ->map(fn (Product $p) => ['product' => $p, 'packs' => collect($p->weights)->mapWithKeys(fn ($w) => [$w => $p->stockFor($w)])
                ->filter(fn ($n) => $n <= Product::LOW_STOCK)->all()])
            ->filter(fn ($row) => $row['packs'])
            ->sortBy(fn ($row) => min($row['packs']))
            ->take($limit)->values();
    }

    private function sales(CarbonImmutable $from, ?CarbonImmutable $to): Collection
    {
        return Order::query()->where('status', '!=', 'cancelled')
            ->where('created_at', '>=', $from->utc())
            ->when($to, fn ($q) => $q->where('created_at', '<', $to->utc()))
            ->get(['total', 'created_at']);
    }

    private function totals(CarbonImmutable $from, ?CarbonImmutable $to): array
    {
        $orders = $this->sales($from, $to);
        $revenue = (int) $orders->sum('total');

        return ['revenue' => $revenue, 'orders' => $orders->count(), 'average' => $orders->count() ? intdiv($revenue, $orders->count()) : 0];
    }

    private function change(int $now, int $before): ?float
    {
        return $before > 0 ? round(($now - $before) / $before * 100, 1) : null;
    }
}
