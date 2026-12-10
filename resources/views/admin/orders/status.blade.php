{{-- Coloured pill for an order status. Pass `status` (a key of Order::STATUSES). --}}
@php
    $tone = [
        'new' => 'bg-saffron/15 text-saffron-deep',
        'confirmed' => 'bg-olive/10 text-olive',
        'packed' => 'bg-paper-deep text-ink',
        'out_for_delivery' => 'bg-leaf/15 text-olive',
        'delivered' => 'bg-leaf text-white',
        'cancelled' => 'bg-chili/10 text-chili',
    ][$status] ?? 'bg-ink-soft/10 text-ink-soft';
@endphp
<span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-bold {{ $tone }}">
    <span class="size-1.5 rounded-full bg-current opacity-70"></span>
    {{ \App\Models\Order::STATUSES[$status] ?? $status }}
</span>
