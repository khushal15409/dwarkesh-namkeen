@extends('admin.layouts.app')

@section('title', 'Customers')

@section('content')
    <x-admin.page-header eyebrow="People" title="Customers"
        description="Shoppers with an account on the website. Guest orders are not linked to an account.">
        <x-slot:actions>
            <a href="{{ route('admin.customers.create') }}" class="btn btn-primary"><x-admin.icon name="plus" :size="17" /> Add customer</a>
        </x-slot:actions>
    </x-admin.page-header>

    @include('admin.partials.flash')

    <x-admin.list-toolbar id="customer-filters" placeholder="Search name, email or mobile" :clear="route('admin.customers.index')">
        <x-slot:filters>
            <x-admin.filter label="Status">
                <select name="status" class="control" aria-label="Account status">
                    <option value="">All customers</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                    <option value="blocked" @selected(($filters['status'] ?? '') === 'blocked')>Blocked ({{ $blockedCount }})</option>
                </select>
            </x-admin.filter>
        </x-slot:filters>
        @if ($total > 0)
            <x-slot:actions>
                <a href="{{ route('admin.customers.export', $filters) }}" data-keep-query="{{ route('admin.customers.export') }}" class="btn border border-line bg-white text-ink hover:border-ink-soft/40 max-sm:px-3.5">
                    <x-admin.icon name="download" :size="17" /> <span class="max-sm:sr-only">Export CSV</span>
                </a>
            </x-slot:actions>
        @endif
    </x-admin.list-toolbar>

    @if ($customers->isEmpty())
        <div class="card grid place-items-center px-6 py-16 text-center">
            <span class="grid size-14 place-items-center rounded-2xl bg-saffron/10 text-saffron"><x-admin.icon name="users" :size="26" /></span>
            @if ($total === 0)
                <h2 class="mt-4 text-lg font-bold">No customers yet</h2>
                <p class="mt-1 max-w-sm text-sm text-ink-soft">When shoppers create an account on the website, they will appear here, newest first.</p>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-ghost mt-4"><x-admin.icon name="external" :size="17" /> Open the website</a>
            @else
                <h2 class="mt-4 text-lg font-bold">Nothing matches</h2>
                <p class="mt-1 max-w-sm text-sm text-ink-soft">Try another name, email or mobile number.</p>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-ghost mt-4">Clear search</a>
            @endif
        </div>
    @else
        <x-admin.data-table label="Customers" filters="customer-filters" :source="route('admin.customers.index')" :total="$total" :paginator="$customers"
            :columns="[['Customer', 'name', 1, ''], ['Mobile', null, 4, ''], ['Joined', 'joined', 5, ''],
                ['Orders', 'orders', 3, 'text-right'], ['Spent', 'spent', 2, 'text-right'], ['', null, 6, 'w-14 text-right']]">
            @include('admin.customers.rows')
        </x-admin.data-table>
    @endif
@endsection
