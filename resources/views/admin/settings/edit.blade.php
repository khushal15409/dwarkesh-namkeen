@extends('admin.layouts.app')

@section('title', 'Store settings')

@php
    // Tab key => label, icon, and the error-key prefixes of the fields it holds.
    $tabs = [
        'general' => ['General', 'store', ['brand', 'phone', 'whatsapp', 'email', 'address']],
        'social' => ['Social', 'share', ['social']],
        'delivery' => ['Delivery', 'truck', ['min_order', 'delivery_charge', 'service_city', 'pincodes', 'area_charges']],
        'payments' => ['Payments', 'wallet', ['cod_enabled', 'online_enabled']],
        'customers' => ['Customers', 'users', ['registration_open', 'guest_checkout']],
        'branding' => ['Branding & SEO', 'image', ['logo', 'favicon', 'og_image', 'seo']],
        'storefront' => ['Storefront', 'eye', ['demo_prices']],
    ];
    $tabErrors = collect($tabs)->map(fn ($tab) => collect($errors->keys())
        ->filter(fn ($key) => \Illuminate\Support\Str::startsWith($key, $tab[2]))->count());
    $active = $tabErrors->filter()->keys()->first() ?? 'general';
@endphp

@section('content')
    <header class="mb-6 sm:mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-saffron">Store</p>
        <h1 class="mt-1 text-[clamp(1.75rem,4vw,2.25rem)] font-bold leading-tight tracking-tight">Store settings</h1>
        <p class="mt-2 max-w-2xl text-[0.9375rem] leading-relaxed text-ink-soft">
            Contact details, delivery rules and storefront switches. Changes go live on the website as soon as you save.
        </p>
    </header>

    @if (session('status'))
        <div role="status" class="mb-6 flex items-start gap-3 rounded-card border border-leaf/40 bg-leaf/10 px-4 py-3.5 text-sm font-semibold text-olive">
            <span class="grid size-6 shrink-0 place-items-center rounded-full bg-leaf text-white"><x-admin.icon name="check" :size="14" /></span>
            <span class="pt-0.5">{{ session('status') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-card border border-chili/30 bg-chili/5 px-4 py-3.5 text-sm font-semibold text-chili">
            <x-admin.icon name="alert" :size="20" />
            <span class="pt-px">Nothing was saved. Fix the {{ $errors->count() === 1 ? 'field' : $errors->count().' fields' }} marked in the red-dot tabs.</span>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" data-dirty-guard="#save-status" enctype="multipart/form-data" novalidate
        data-tabs @if ($errors->any()) data-tabs-locked @endif>
        @csrf
        @method('PUT')

        {{-- Tab bar: scrolls sideways when the tabs do not fit; stacked icons on phones, pills from sm up --}}
        <div class="mb-6 max-w-full">
            <div role="tablist" aria-label="Settings sections" class="no-scrollbar flex max-w-full gap-1 overflow-x-auto rounded-2xl border border-line bg-white p-1.5 sm:inline-flex">
                @foreach ($tabs as $key => [$label, $icon])
                    <button type="button" role="tab" id="tab-{{ $key }}" data-tab="{{ $key }}" aria-controls="panel-{{ $key }}"
                        aria-selected="{{ $key === $active ? 'true' : 'false' }}" tabindex="{{ $key === $active ? 0 : -1 }}"
                        class="relative flex min-h-14 min-w-[5.25rem] shrink-0 flex-col items-center justify-center gap-1 rounded-xl px-1 text-xs font-semibold sm:min-h-11 sm:flex-row sm:gap-2 sm:whitespace-nowrap sm:text-sm text-ink-soft transition duration-150
                               hover:bg-paper hover:text-ink aria-selected:bg-olive aria-selected:text-white aria-selected:shadow-sm sm:px-5">
                        <x-admin.icon :name="$icon" :size="18" />
                        {{ $label }}
                        @if ($tabErrors[$key])
                            <span class="absolute top-1.5 right-1.5 size-2 rounded-full bg-chili ring-2 ring-white"><span class="sr-only">has errors</span></span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_19rem]">
            <div class="min-w-0">
                @foreach (array_keys($tabs) as $key)
                    <div role="tabpanel" id="panel-{{ $key }}" aria-labelledby="tab-{{ $key }}" class="grid gap-5 sm:gap-6" @if ($key !== $active) hidden @endif>
                        @include('admin.settings.tabs.'.$key)
                    </div>
                @endforeach
            </div>

            @include('admin.settings.partials.summary')
        </div>

        {{-- Sticky save bar --}}
        <div class="fixed inset-x-0 bottom-0 z-20 border-t border-line bg-paper/90 backdrop-blur lg:left-[17rem]">
            <div class="flex w-full items-center justify-between gap-4 px-4 py-3 sm:px-8 lg:px-12">
                <p id="save-status" class="group/save flex min-w-0 items-center gap-2 text-sm font-semibold text-ink-soft" aria-live="polite">
                    <span class="size-2 shrink-0 rounded-full bg-leaf group-data-[dirty]/save:bg-saffron"></span>
                    <span class="truncate group-data-[dirty]/save:hidden">All changes saved</span>
                    <span class="hidden truncate text-ink group-data-[dirty]/save:inline">Unsaved changes</span>
                </p>
                <button type="submit" class="btn btn-primary shrink-0">
                    <x-admin.icon name="check" :size="17" /> <span>Save<span class="hidden sm:inline"> settings</span></span>
                </button>
            </div>
        </div>
    </form>
@endsection
