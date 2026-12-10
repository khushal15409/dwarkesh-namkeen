{{-- Customer table rows; also sent to DataTables as JSON. --}}
@php($tz = config('admin.timezone'))
@foreach ($customers as $customer)
    <tr>
        <td class="max-w-0 min-w-52">
            <a href="{{ route('admin.customers.show', $customer) }}" class="flex min-w-0 items-center gap-3 hover:text-saffron">
                @include('admin.customers.avatar')
                <span class="min-w-0">
                    <span class="flex items-center gap-2">
                        <span class="truncate font-bold">{{ $customer->name }}</span>
                        @if ($customer->isBlocked()) @include('admin.customers.blocked') @endif
                    </span>
                    <span class="block truncate text-sm text-ink-soft">{{ $customer->email }}</span>
                </span>
            </a>
        </td>
        <td class="text-ink-soft tabular-nums whitespace-nowrap">{{ $customer->phone ?: '—' }}</td>
        <td class="text-ink-soft whitespace-nowrap">{{ $customer->created_at->timezone($tz)->format('j M Y') }}</td>
        <td class="text-right tabular-nums">{{ $customer->orders_count }}</td>
        <td class="text-right font-bold text-ink tabular-nums whitespace-nowrap">₹{{ number_format((int) $customer->spent) }}</td>
        <td class="text-right">
            <a href="{{ route('admin.customers.show', $customer) }}" title="Open customer" class="inline-grid size-11 place-items-center rounded-full text-ink-soft transition hover:bg-saffron/10 hover:text-saffron">
                <x-admin.icon name="next" :size="18" /><span class="sr-only">Open {{ $customer->name }}</span>
            </a>
        </td>
    </tr>
@endforeach
