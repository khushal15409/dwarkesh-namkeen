@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')
    <x-admin.page-header eyebrow="Catalogue" title="Categories"
        description="Group products on the website. Hidden categories, and every product in them, disappear from the shop.">
        <x-slot:actions>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><x-admin.icon name="plus" :size="17" /> New category</a>
        </x-slot:actions>
    </x-admin.page-header>

    @include('admin.partials.flash')

    @if ($categories->isEmpty())
        <div class="card grid place-items-center px-6 py-16 text-center">
            <span class="grid size-14 place-items-center rounded-2xl bg-saffron/10 text-saffron"><x-admin.icon name="tag" :size="26" /></span>
            <h2 class="mt-4 text-lg font-bold">No categories yet</h2>
            <p class="mt-1 max-w-sm text-sm text-ink-soft">Add your first category, such as Sev or Gathiya, then add products to it.</p>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mt-6"><x-admin.icon name="plus" :size="17" /> New category</a>
        </div>
    @else
        <div class="card overflow-hidden">
            {{-- Column labels (desktop only) --}}
            <div class="hidden grid-cols-[3.5rem_minmax(0,1fr)_7rem_7rem_6.5rem] items-center gap-4 border-b border-line/70 bg-paper/60 px-5 py-3 text-xs font-bold uppercase tracking-wider text-ink-soft md:grid">
                <span></span><span>Category</span><span>Products</span><span>Status</span><span class="text-right">Actions</span>
            </div>
            <ul class="divide-y divide-line/70">
                @foreach ($categories as $category)
                    @php($img = $category->image ? asset('storage/'.$category->image) : asset(config('admin.placeholder_images.category')))
                    <li class="grid grid-cols-[3.5rem_minmax(0,1fr)_auto] items-center gap-x-4 gap-y-2 px-4 py-3.5 transition hover:bg-paper/50 sm:px-5 md:grid-cols-[3.5rem_minmax(0,1fr)_7rem_7rem_6.5rem]">
                        <img src="{{ $img }}" alt="" class="size-14 rounded-xl border border-line bg-paper object-cover" loading="lazy">
                        <div class="min-w-0">
                            <p class="truncate font-bold text-ink">{{ $category->name_gu }}</p>
                            <p class="truncate text-sm text-ink-soft">{{ $category->name_en }} <span class="text-ink-soft/60">· /{{ $category->slug }}</span></p>
                            {{-- Compact meta on phones --}}
                            <p class="mt-1 flex items-center gap-2 text-xs text-ink-soft md:hidden">
                                <span>{{ $category->products_count }} {{ \Illuminate\Support\Str::plural('product', $category->products_count) }}</span>
                                @include('admin.partials.status-pill', ['active' => $category->is_active])
                            </p>
                        </div>
                        <a href="{{ route('admin.products.index', ['category' => $category->id]) }}"
                            class="hidden text-sm font-semibold text-ink underline-offset-4 hover:text-saffron hover:underline md:block">
                            {{ $category->products_count }} {{ \Illuminate\Support\Str::plural('product', $category->products_count) }}
                        </a>
                        <span class="hidden md:block">@include('admin.partials.status-pill', ['active' => $category->is_active])</span>
                        @include('admin.partials.row-actions', [
                            'edit' => route('admin.categories.edit', $category),
                            'delete' => route('admin.categories.destroy', $category),
                            'name' => $category->name_en,
                        ])
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection
