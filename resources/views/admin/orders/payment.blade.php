{{-- Payment method and state of an order as one pill. Cash orders are collected on delivery. --}}
@php
    $tone = match (true) {
        $order->payment_method === 'cod' => 'bg-paper-deep text-ink',
        $order->payment_status === 'paid' => 'bg-leaf/15 text-olive',
        $order->payment_status === 'failed' => 'bg-chili/10 text-chili',
        $order->payment_status === 'refunded' => 'bg-ink-soft/10 text-ink-soft',
        default => 'bg-saffron/15 text-saffron-deep',
    };
    $label = $order->payment_method === 'cod'
        ? 'Cash'
        : 'Online · '.\App\Models\Order::PAYMENT_STATUSES[$order->payment_status];
@endphp
<span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-bold {{ $tone }}">
    <x-admin.icon :name="$order->payment_method === 'cod' ? 'rupee' : 'wallet'" :size="12" />
    {{ $label }}
</span>
