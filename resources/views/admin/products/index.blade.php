@extends('admin.layouts.app')

@section('title', 'Products')

@php
    $filtered = array_filter($filters ?? []) !== [];
    $statuses = ['' => 'All statuses', 'live' => 'Live', 'hidden' => 'Hidden', 'offer' => 'On offer', 'low' => 'Low stock'];
    $packLabel = fn (int $w) => $w >= 1000 ? ($w / 1000).' kg' : $w.' g';
@endphp

@section('content')
    <x-admin.page-header eyebrow="Catalogue" title="Products"
        description="Prices are per KG; the website works out each pack price. Hidden products stay here but leave the shop.">
        <x-slot:actions>
            <a href="{{ route('admin.products.create', array_filter(['category' => $filters['category'] ?? null])) }}" class="btn btn-primary">
                <x-admin.icon name="plus" :size="17" /> New product
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    @include('admin.partials.flash')

    {{-- Filters --}}
    <form method="GET" role="search" data-auto-submit class="card mb-5 grid gap-3 p-3 sm:grid-cols-[minmax(0,1fr)_12rem_10rem_auto] sm:items-center">
        <label class="relative">
            <span class="sr-only">Search products</span>
            <x-admin.icon name="search" :size="18" class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-ink-soft/70" />
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name or web address" class="control pl-10">
        </label>
        <label>
            <span class="sr-only">Category</span>
            <select name="category" class="control">
                <option value="">All categories</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(($filters['category'] ?? null) == $c->id)>{{ $c->name_en }}</option>
                @endforeach
            </select>
        </label>
        <label>
            <span class="sr-only">Status</span>
            <select name="status" class="control">
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex gap-2">
            <button type="submit" class="btn border border-line bg-white text-ink hover:border-ink-soft/40 sm:hidden">Search</button>
            @if ($filtered)
                <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Clear</a>
            @endif
        </div>
    </form>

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
        <div class="card overflow-hidden">
            <div class="hidden grid-cols-[3.5rem_minmax(0,1.4fr)_7.5rem_minmax(0,1fr)_6rem_6.5rem] items-center gap-4 border-b border-line/70 bg-paper/60 px-5 py-3 text-xs font-bold uppercase tracking-wider text-ink-soft lg:grid">
                <span></span><span>Product</span><span>Price / KG</span><span>Packs in stock</span><span>Status</span><span class="text-right">Actions</span>
            </div>
            <ul class="divide-y divide-line/70">
                @foreach ($products as $product)
                    @php($img = $product->image ? asset('storage/'.$product->image) : asset(config('admin.placeholder_images.product')))
                    <li class="grid grid-cols-[3.5rem_minmax(0,1fr)_auto] items-center gap-x-4 gap-y-3 px-4 py-3.5 transition hover:bg-paper/50 sm:px-5
                               lg:grid-cols-[3.5rem_minmax(0,1.4fr)_7.5rem_minmax(0,1fr)_6rem_6.5rem]">
                        <img src="{{ $img }}" alt="" class="size-14 rounded-xl border border-line bg-paper object-cover" loading="lazy">
                        <div class="min-w-0">
                            <p class="flex items-center gap-2 font-bold text-ink">
                                <span class="truncate">{{ $product->name_gu }}</span>
                                @if ($product->is_offer)
                                    <span class="shrink-0 rounded-md bg-saffron/15 px-1.5 py-0.5 text-[0.625rem] font-bold uppercase tracking-wide text-saffron-deep">Offer</span>
                                @endif
                            </p>
                            <p class="truncate text-sm text-ink-soft">{{ $product->name_en }} · {{ $product->category->name_en }}</p>
                        </div>

                        {{-- Price: own column on desktop, below the name on smaller screens --}}
                        <p class="col-span-3 col-start-2 row-start-2 text-sm lg:col-span-1 lg:col-start-auto lg:row-start-auto">
                            <span class="font-bold text-ink">₹{{ number_format($product->price_per_kg) }}</span>
                            @if ($product->mrp_per_kg > $product->price_per_kg)
                                <span class="ml-1 text-ink-soft line-through">₹{{ number_format($product->mrp_per_kg) }}</span>
                            @endif
                        </p>

                        <div class="col-span-3 col-start-2 row-start-3 flex flex-wrap gap-1.5 lg:col-span-1 lg:col-start-auto lg:row-start-auto">
                            @foreach ($product->weights as $w)
                                @php($qty = $product->stockFor($w))
                                <span @class([
                                    'inline-flex items-center gap-1 rounded-lg border px-2 py-1 text-xs font-semibold',
                                    'border-chili/30 bg-chili/5 text-chili' => $qty === 0,
                                    'border-saffron/30 bg-saffron/5 text-saffron-deep' => $qty > 0 && $qty <= \App\Models\Product::LOW_STOCK,
                                    'border-line bg-white text-ink-soft' => $qty > \App\Models\Product::LOW_STOCK,
                                ]) title="{{ $qty === 0 ? 'Out of stock' : $qty.' packs' }}">
                                    {{ $packLabel($w) }} <span class="text-ink">{{ $qty === 0 ? 'Out' : $qty }}</span>
                                </span>
                            @endforeach
                        </div>

                        <span class="col-span-3 col-start-2 row-start-4 lg:col-span-1 lg:col-start-auto lg:row-start-auto">
                            @include('admin.partials.status-pill', ['active' => $product->is_active])
                        </span>

                        <div class="col-start-3 row-start-1 lg:col-start-auto lg:row-start-auto">
                            @include('admin.partials.row-actions', [
                                'edit' => route('admin.products.edit', $product),
                                'delete' => route('admin.products.destroy', $product),
                                'name' => $product->name_en,
                            ])
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        {{ $products->links('admin.partials.pagination') }}
    @endif
@endsection
