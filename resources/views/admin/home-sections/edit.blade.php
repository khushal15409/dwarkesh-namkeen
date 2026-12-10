@extends('admin.layouts.app')

@section('title', 'Home sections')

@php
    use App\Models\HomeSectionItem;
    $byId = $products->keyBy('id');
    $imageOf = fn ($p) => $p->image ? asset('storage/'.$p->image) : asset(config('admin.placeholder_images.product'));
    $active = 'best';
@endphp

@section('content')
    <x-admin.page-header eyebrow="Storefront" title="Home sections"
        description="Pick the products for each home page row and set their order. Hidden products are skipped on the website." />

    @include('admin.partials.flash')

    <form method="POST" action="{{ route('admin.home-sections.update') }}" data-dirty-guard="#save-status" data-tabs novalidate>
        @csrf
        @method('PUT')

        <div class="mb-6">
            <div role="tablist" aria-label="Home sections" class="grid grid-cols-2 gap-1 rounded-2xl border border-line bg-white p-1.5 sm:inline-flex">
                @foreach (HomeSectionItem::SECTIONS as $key => $label)
                    <button type="button" role="tab" id="tab-{{ $key }}" data-tab="{{ $key }}" aria-controls="panel-{{ $key }}"
                        aria-selected="{{ $key === $active ? 'true' : 'false' }}" tabindex="{{ $key === $active ? 0 : -1 }}"
                        class="flex min-h-11 items-center justify-center gap-2 whitespace-nowrap rounded-xl px-4 text-sm font-semibold text-ink-soft transition duration-150
                               hover:bg-paper hover:text-ink aria-selected:bg-olive aria-selected:text-white aria-selected:shadow-sm sm:px-5">
                        {{ $label }}
                        <span data-tab-count="{{ $key }}" class="rounded-full bg-ink-soft/10 px-1.5 text-xs tabular-nums">{{ count($picked[$key] ?? []) }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        @foreach (HomeSectionItem::SECTIONS as $key => $label)
            @php($ids = array_values(array_filter($picked[$key] ?? [], fn ($id) => $byId->has($id))))
            <div role="tabpanel" id="panel-{{ $key }}" aria-labelledby="tab-{{ $key }}" @if ($key !== $active) hidden @endif>
                <section class="card overflow-hidden" data-picker="{{ $key }}" data-max="{{ HomeSectionItem::MAX_PER_SECTION }}">
                    <header class="flex flex-wrap items-center gap-3 border-b border-line/70 bg-paper/60 px-4 py-4 sm:px-6">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-saffron/10 text-saffron"><x-admin.icon name="layout" :size="20" /></span>
                        <div class="min-w-0 flex-1">
                            <h2 class="text-[0.9375rem] font-bold">{{ $label }}</h2>
                            <p class="text-[0.8125rem] text-ink-soft">Shown in this order. Up to {{ HomeSectionItem::MAX_PER_SECTION }} products.</p>
                        </div>
                        <span class="rounded-full bg-white px-3 py-1 text-xs font-bold tabular-nums text-ink-soft ring-1 ring-line">
                            <span data-picker-count>{{ count($ids) }}</span> / {{ HomeSectionItem::MAX_PER_SECTION }}
                        </span>
                    </header>

                    <ol data-picker-list class="divide-y divide-line/70">
                        @foreach ($ids as $id)
                            @include('admin.home-sections.partials.row', ['product' => $byId[$id], 'section' => $key, 'img' => $imageOf($byId[$id])])
                        @endforeach
                    </ol>
                    <p data-picker-empty class="px-6 py-10 text-center text-sm text-ink-soft" @if ($ids) hidden @endif>
                        No products yet. This row is hidden on the home page until you add some.
                    </p>

                    {{-- Add a product --}}
                    <div class="flex flex-col gap-2 border-t border-line/70 bg-paper/40 p-4 sm:flex-row sm:px-6">
                        <label class="min-w-0 flex-1">
                            <span class="sr-only">Product to add to {{ $label }}</span>
                            <select data-picker-select class="control">
                                <option value="">Choose a product to add…</option>
                                @foreach ($products as $p)
                                    <option value="{{ $p->id }}" data-gu="{{ $p->name_gu }}" data-en="{{ $p->name_en }}"
                                        data-cat="{{ $p->category->name_en }}" data-img="{{ $imageOf($p) }}" data-live="{{ $p->is_active ? 1 : 0 }}"
                                        @disabled(in_array($p->id, $ids, true))>
                                        {{ $p->name_en }} · {{ $p->category->name_en }}{{ $p->is_active ? '' : ' (hidden)' }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <button type="button" data-picker-add class="btn border border-dashed border-saffron/50 text-saffron hover:border-saffron hover:bg-saffron/5">
                            <x-admin.icon name="plus" :size="17" /> Add
                        </button>
                    </div>
                    <p data-picker-full class="px-4 pb-4 text-xs font-semibold text-chili sm:px-6" hidden>This section is full. Remove a product to add another.</p>

                    <template>@include('admin.home-sections.partials.row', ['product' => null, 'section' => $key, 'img' => ''])</template>
                </section>
                <x-admin.error :message="$errors->first('sections.'.$key) ?: $errors->first('sections.'.$key.'.*')" />
            </div>
        @endforeach

        <x-admin.save-bar label="Save sections" />
    </form>
@endsection
