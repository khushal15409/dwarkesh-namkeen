@extends('admin.layouts.app')

@section('title', 'Products')

@php
    $statuses = ['' => 'All statuses', 'live' => 'Live', 'hidden' => 'Hidden', 'offer' => 'On offer', 'low' => 'Low stock'];
@endphp

@section('content')
    <x-admin.page-header eyebrow="Catalogue" title="Products"
        description="Prices are per KG; the website works out each pack price. Hidden products stay here but leave the shop." />

    @include('admin.partials.flash')

    <x-admin.list-toolbar id="product-filters" placeholder="Search name or web address" :clear="route('admin.products.index')">
        <x-slot:filters>
            <x-admin.filter label="Category">
                <select name="category" class="control">
                    <option value="">All categories</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(($filters['category'] ?? null) == $c->id)>{{ $c->name_en }}</option>
                    @endforeach
                </select>
            </x-admin.filter>
            <x-admin.filter label="Status">
                <select name="status" class="control">
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-admin.filter>
        </x-slot:filters>
        <x-slot:actions>
        <a href="{{ route('admin.products.create', array_filter(['category' => $filters['category'] ?? null])) }}" class="btn btn-primary max-sm:px-3.5">
                <x-admin.icon name="plus" :size="17" /> <span class="max-sm:sr-only">New product</span>
            </a>
        </x-slot:actions>
    </x-admin.list-toolbar>

    @if ($products->isEmpty())
        <div class="card grid place-items-center px-6 py-16 text-center">
            <span class="grid size-14 place-items-center rounded-2xl bg-saffron/10 text-saffron"><x-admin.icon name="package" :size="26" /></span>
            @if ($total === 0)
                <h2 class="mt-4 text-lg font-bold">No products yet</h2>
                <p class="mt-1 max-w-sm text-sm text-ink-soft">Add your first product with its per-KG price and pack sizes.</p>
                <a href="{{ route('admin.products.create') }}" class="btn btn-primary mt-6"><x-admin.icon name="plus" :size="17" /> New product</a>
            @else
                <h2 class="mt-4 text-lg font-bold">Nothing matches</h2>
                <p class="mt-1 max-w-sm text-sm text-ink-soft">Try another search or clear the filters.</p>
                <a href="{{ route('admin.products.index') }}" class="btn btn-ghost mt-4">Clear filters</a>
            @endif
        </div>
    @else
        <x-admin.data-table label="Products" filters="product-filters" :source="route('admin.products.index')" :total="$total" :paginator="$products"
            :columns="[['', null, 3, 'w-20'], ['Product', 'name', 1, ''], ['Category', 'category', 5, ''], ['Price / KG', 'price', 2, 'whitespace-nowrap'],
                ['Packs in stock', null, 6, ''], ['Status', 'status', 4, ''], ['', null, 1, 'w-28 text-right']]">
            @include('admin.products.rows')
        </x-admin.data-table>
    @endif
@endsection
