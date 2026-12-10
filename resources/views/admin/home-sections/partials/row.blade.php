{{-- One picked product. With $product null it is the <template> row that admin.js fills in. --}}
<li data-picker-row class="flex items-center gap-3 px-4 py-3 sm:gap-4 sm:px-6">
    <input type="hidden" name="sections[{{ $section }}][]" value="{{ $product?->id }}" data-field="id">
    <span data-picker-pos class="w-6 shrink-0 text-center text-sm font-bold tabular-nums text-ink-soft/70"></span>
    <img src="{{ $img }}" data-field="img" alt="" class="size-12 shrink-0 rounded-xl border border-line bg-paper object-cover">
    <div class="min-w-0 flex-1">
        <p class="flex items-center gap-2 font-bold text-ink">
            <span data-field="gu" class="truncate">{{ $product?->name_gu }}</span>
            <span data-field="hidden" class="shrink-0 rounded-md bg-ink-soft/10 px-1.5 py-0.5 text-[0.625rem] font-bold uppercase tracking-wide text-ink-soft"
                @if (! $product || $product->is_active) hidden @endif>Hidden</span>
        </p>
        <p class="truncate text-sm text-ink-soft"><span data-field="en">{{ $product?->name_en }}</span> · <span data-field="cat">{{ $product?->category->name_en }}</span></p>
    </div>
    <div class="flex shrink-0">
        <button type="button" data-picker-move="-1" title="Move up" class="grid size-11 place-items-center rounded-full text-ink-soft transition hover:bg-paper-deep hover:text-ink disabled:opacity-30">
            <x-admin.icon name="back" :size="18" class="rotate-90" /><span class="sr-only">Move up</span>
        </button>
        <button type="button" data-picker-move="1" title="Move down" class="grid size-11 place-items-center rounded-full text-ink-soft transition hover:bg-paper-deep hover:text-ink disabled:opacity-30">
            <x-admin.icon name="next" :size="18" class="rotate-90" /><span class="sr-only">Move down</span>
        </button>
        <button type="button" data-picker-remove title="Remove" class="grid size-11 place-items-center rounded-full text-ink-soft transition hover:bg-chili/10 hover:text-chili">
            <x-admin.icon name="x" :size="18" /><span class="sr-only">Remove</span>
        </button>
    </div>
</li>
