@extends('admin.layouts.app')

@section('title', 'Orders')

@php
    $all = $counts->sum();
    $chip = fn (?string $status) => request()->fullUrlWithQuery(['status' => $status, 'page' => null]);
@endphp

@section('content')
    <x-admin.page-header eyebrow="Sales" title="Orders"
        description="Every order placed on the website. Prices were worked out by the server at checkout. Online orders count as new once paid." />

    @include('admin.partials.flash')

    {{-- Status filter --}}
    <nav aria-label="Filter by status" class="no-scrollbar -mx-4 mb-4 flex gap-2 overflow-x-auto px-4 sm:mx-0 sm:flex-wrap sm:px-0">
        @foreach (['' => 'All'] + \App\Models\Order::STATUSES as $value => $label)
            @php($on = ($filters['status'] ?? '') === $value)
            <a href="{{ $chip($value ?: null) }}" @if ($on) aria-current="true" @endif
                @class([
                    'inline-flex min-h-11 shrink-0 items-center gap-2 rounded-full border px-4 text-sm font-semibold transition duration-150',
                    'border-olive bg-olive text-white' => $on,
                    'border-line bg-white text-ink-soft hover:border-ink-soft/40 hover:text-ink' => ! $on,
                ])>
                {{ $label }}
                <span @class(['rounded-full px-1.5 text-xs font-bold tabular-nums', 'bg-white/20' => $on, 'bg-paper-deep text-ink' => ! $on])>{{ $value ? ($counts[$value] ?? 0) : $all }}</span>
            </a>
        @endforeach
    </nav>

    <x-admin.list-toolbar id="order-filters" placeholder="Order number, name or phone" :clear="route('admin.orders.index')" panel>
        @if ($filters['status'] ?? null)
            <x-slot:hidden><input type="hidden" name="status" value="{{ $filters['status'] }}"></x-slot:hidden>
        @endif
        <x-slot:filters>
            <x-admin.filter label="Payment method">
                <select name="method" class="control" aria-label="Payment method">
                    <option value="">Any method</option>
                    @foreach (\App\Models\Order::PAYMENT_METHODS as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['method'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-admin.filter>
            <x-admin.filter label="Payment status">
                <select name="payment" class="control" aria-label="Payment status">
                    <option value="">Any payment</option>
                    @foreach (\App\Models\Order::PAYMENT_STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['payment'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-admin.filter>
            <x-admin.filter label="From">
                <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="control" aria-label="Placed from" @error('to') aria-invalid="true" @enderror>
            </x-admin.filter>
            <x-admin.filter label="To">
                <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="control" aria-label="Placed up to" @error('to') aria-invalid="true" @enderror>
            </x-admin.filter>
        </x-slot:filters>
    </x-admin.list-toolbar>
    @error('to')<p class="field-error -mt-3 mb-4">{{ $message }}</p>@enderror

    @if ($orders->isEmpty())
        <div class="card grid place-items-center px-6 py-16 text-center">
            <span class="grid size-14 place-items-center rounded-2xl bg-saffron/10 text-saffron"><x-admin.icon name="receipt" :size="26" /></span>
            @if ($all === 0)
                <h2 class="mt-4 text-lg font-bold">No orders yet</h2>
                <p class="mt-1 max-w-sm text-sm text-ink-soft">Orders placed at checkout on the website will appear here, newest first.</p>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-ghost mt-4"><x-admin.icon name="external" :size="17" /> Open the website</a>
            @else
                <h2 class="mt-4 text-lg font-bold">Nothing matches</h2>
                <p class="mt-1 max-w-sm text-sm text-ink-soft">Try another search, status or date range.</p>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost mt-4">Clear filters</a>
            @endif
        </div>
    @else
        <x-admin.data-table label="Orders" filters="order-filters" :source="route('admin.orders.index')" :total="$all" :paginator="$orders"
            :columns="[['Order', 'date', 1, ''], ['Customer', 'customer', 3, ''], ['Items', 'items', 5, ''],
                ['Total', 'total', 2, 'text-right'], ['Payment', null, 4, ''], ['Status', 'status', 2, ''], ['', null, 4, 'w-14 text-right']]">
            @include('admin.orders.rows')
        </x-admin.data-table>
    @endif
@endsection
