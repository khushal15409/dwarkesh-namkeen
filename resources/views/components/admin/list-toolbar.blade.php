{{--
    Search + filters + main action above a list, joined to the table under it.
    id: form id (the table's `filters`). placeholder: search hint. clear: URL that drops every filter.
    Slots: filters (x-admin.filter fields), actions (buttons on the right), hidden (hidden inputs).
    panel: true keeps filters behind the Filters button on every screen; otherwise they sit inline on wide screens.
    On phones filters always open as a bottom sheet.
--}}
@props(['id', 'placeholder' => 'Search', 'clear', 'panel' => false])
@php
    $values = collect(request()->query())->except(['page', 'sort', 'dir'])->filter(fn ($v) => filled($v));
    $hasFilters = isset($filters) && trim($filters) !== '';
@endphp
<form id="{{ $id }}" method="GET" role="search" data-list-toolbar {{ $attributes->merge(['class' => 'list-toolbar card']) }}>
    {{ $hidden ?? '' }}
    <div class="flex flex-wrap items-center gap-2 p-3 sm:gap-3 sm:p-4">
        <label class="relative min-w-0 flex-1 basis-40">
            <span class="sr-only">{{ $placeholder }}</span>
            <x-admin.icon name="search" :size="18" class="pointer-events-none absolute top-1/2 left-3.5 -translate-y-1/2 text-ink-soft/70" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}" class="control pl-10" autocomplete="off">
        </label>

        @if ($hasFilters)
            <div class="tb-scrim" data-filter-close></div>
            <div id="{{ $id }}-panel" class="tb-filters" data-mode="{{ $panel ? 'panel' : 'inline' }}" role="group" aria-label="Filters">
                <div class="tb-head">
                    <p class="font-bold">Filters</p>
                    <button type="button" data-filter-close class="-mr-2 grid size-11 place-items-center rounded-full text-ink-soft hover:bg-paper-deep hover:text-ink">
                        <x-admin.icon name="x" :size="20" /><span class="sr-only">Close filters</span>
                    </button>
                </div>
                <div class="tb-fields">{{ $filters }}</div>
                <div class="tb-foot">
                    <a href="{{ $clear }}" class="btn btn-ghost">Reset</a>
                    <button type="submit" class="btn btn-primary flex-1" data-filter-close>Show results</button>
                </div>
            </div>
            <button type="button" data-filter-toggle aria-controls="{{ $id }}-panel" aria-expanded="false"
                @class(['tb-toggle', 'lg:hidden' => ! $panel])>
                <x-admin.icon name="sliders" :size="18" />
                <span class="max-sm:sr-only">Filters</span>
                <span data-filter-count class="tb-count" hidden></span>
            </button>
        @endif

        <a href="{{ $clear }}" data-filter-clear @if ($values->isEmpty()) hidden @endif
            class="inline-flex min-h-11 items-center gap-1.5 rounded-full px-3 text-sm font-semibold text-ink-soft transition hover:bg-paper-deep hover:text-ink">
            <x-admin.icon name="x" :size="16" /> <span class="max-sm:sr-only">Clear</span>
        </a>

        @isset($actions)
            <div class="ml-auto flex shrink-0 items-center gap-2">{{ $actions }}</div>
        @endisset
    </div>
</form>
