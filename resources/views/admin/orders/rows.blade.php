{{-- Order table rows; also sent to DataTables as JSON. --}}
@php($tz = config('admin.timezone'))
@foreach ($orders as $order)
    <tr>
        <td class="whitespace-nowrap">
            <a href="{{ route('admin.orders.show', $order) }}" class="block font-bold text-ink tabular-nums hover:text-saffron">{{ $order->number }}</a>
            <span class="block text-sm text-ink-soft">{{ $order->created_at->timezone($tz)->format('j M, g:i a') }}</span>
        </td>
        <td class="max-w-0 min-w-40">
            <span class="block truncate font-semibold text-ink">{{ $order->customer_name }}</span>
            <span class="block text-sm text-ink-soft tabular-nums">{{ $order->customer_phone }} · {{ $order->pincode }}</span>
        </td>
        <td class="text-ink-soft whitespace-nowrap">{{ $order->items_count }} {{ \Illuminate\Support\Str::plural('item', $order->items_count) }}</td>
        <td class="text-right font-bold text-ink tabular-nums whitespace-nowrap">₹{{ number_format($order->total) }}</td>
        <td>@include('admin.orders.payment')</td>
        <td>@include('admin.orders.status', ['status' => $order->status])</td>
        <td class="text-right">
            <a href="{{ route('admin.orders.show', $order) }}" title="Open order" class="inline-grid size-11 place-items-center rounded-full text-ink-soft transition hover:bg-saffron/10 hover:text-saffron">
                <x-admin.icon name="next" :size="18" /><span class="sr-only">Open order {{ $order->number }}</span>
            </a>
        </td>
    </tr>
@endforeach
