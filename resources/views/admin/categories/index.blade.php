@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')
    <x-admin.page-header eyebrow="Catalogue" title="Categories"
        description="Group products on the website. Hidden categories, and every product in them, disappear from the shop." />

    @include('admin.partials.flash')

    @if ($categories->isEmpty())
        <div class="card grid place-items-center px-6 py-16 text-center">
            <span class="grid size-14 place-items-center rounded-2xl bg-saffron/10 text-saffron"><x-admin.icon name="tag" :size="26" /></span>
            <h2 class="mt-4 text-lg font-bold">No categories yet</h2>
            <p class="mt-1 max-w-sm text-sm text-ink-soft">Add your first category, such as Sev or Gathiya, then add products to it.</p>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mt-6"><x-admin.icon name="plus" :size="17" /> New category</a>
        </div>
    @else
        <x-admin.list-toolbar id="category-filters" placeholder="Search categories" :clear="route('admin.categories.index')">
            <x-slot:actions>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary max-sm:px-3.5"><x-admin.icon name="plus" :size="17" /> <span class="max-sm:sr-only">New category</span></a>
            </x-slot:actions>
        </x-admin.list-toolbar>
        <x-admin.data-table label="Categories" filters="category-filters"
            :columns="[['', null, 4, 'w-20'], ['Category', 'name', 1, ''], ['Products', 'products', 3, ''], ['Status', 'status', 2, ''], ['', null, 1, 'w-28 text-right']]">
            @foreach ($categories as $category)
                <tr>
                    <td><img src="{{ $category->image ? asset('storage/'.$category->image) : asset(config('admin.placeholder_images.category')) }}" alt=""
                            class="size-12 rounded-xl border border-line bg-paper object-cover" loading="lazy"></td>
                    <td class="max-w-0 min-w-44" data-order="{{ $category->name_en }}">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="block truncate font-bold text-ink hover:text-saffron">{{ $category->name_gu }}</a>
                        <span class="block truncate text-sm text-ink-soft">{{ $category->name_en }} <span class="text-ink-soft/60">· /shop/{{ $category->slug }}</span></span>
                    </td>
                    <td data-order="{{ $category->products_count }}">
                        <a href="{{ route('admin.products.index', ['category' => $category->id]) }}" class="text-sm font-semibold whitespace-nowrap text-ink underline-offset-4 hover:text-saffron hover:underline">
                            {{ $category->products_count }} {{ \Illuminate\Support\Str::plural('product', $category->products_count) }}
                        </a>
                    </td>
                    <td data-order="{{ (int) $category->is_active }}">@include('admin.partials.status-pill', ['active' => $category->is_active])</td>
                    <td class="text-right">
                        @include('admin.partials.row-actions', [
                            'edit' => route('admin.categories.edit', $category),
                            'delete' => route('admin.categories.destroy', $category),
                            'name' => $category->name_en,
                        ])
                    </td>
                </tr>
            @endforeach
        </x-admin.data-table>
    @endif
@endsection
