{{-- Settings card: icon + title header, fields in a responsive grid. Optional `aside` slot sits right of the title. --}}
@props(['title', 'description' => null, 'icon' => null])
@php($id = 'card-'.\Illuminate\Support\Str::slug($title))
<section aria-labelledby="{{ $id }}" {{ $attributes->merge(['class' => 'card overflow-hidden']) }}>
    <header class="flex items-start gap-3.5 border-b border-line/70 bg-paper/60 px-4 py-4 sm:px-6">
        @if ($icon)
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-saffron/10 text-saffron">
                <x-admin.icon :name="$icon" :size="20" />
            </span>
        @endif
        <div class="min-w-0 flex-1">
            <h3 id="{{ $id }}" class="text-[0.9375rem] font-bold leading-snug text-ink">{{ $title }}</h3>
            @if ($description)
                <p class="mt-0.5 text-[0.8125rem] leading-relaxed text-ink-soft">{{ $description }}</p>
            @endif
        </div>
        {{ $aside ?? '' }}
    </header>
    <div class="grid gap-5 p-4 sm:grid-cols-2 sm:p-6">
        {{ $slot }}
    </div>
</section>
