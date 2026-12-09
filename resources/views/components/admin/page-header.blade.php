{{-- Page title block. Optional `actions` slot sits on the right (below the title on phones). --}}
@props(['eyebrow', 'title', 'description' => null, 'back' => null])
<header class="mb-6 flex flex-col gap-4 sm:mb-8 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0">
        @if ($back)
            <a href="{{ $back }}" class="mb-3 -ml-2 inline-flex min-h-11 items-center gap-1.5 rounded-full px-2 text-sm font-semibold text-ink-soft transition hover:text-ink">
                <x-admin.icon name="back" :size="17" /> Back
            </a>
        @endif
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-saffron">{{ $eyebrow }}</p>
        <h1 class="mt-1 break-words text-[clamp(1.75rem,4vw,2.25rem)] font-bold leading-tight tracking-tight">{{ $title }}</h1>
        @if ($description)
            <p class="mt-2 max-w-2xl text-[0.9375rem] leading-relaxed text-ink-soft">{{ $description }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex shrink-0 flex-wrap gap-2">{{ $actions }}</div>
    @endisset
</header>
