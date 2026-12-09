{{-- Sticky bottom bar for long forms. Place inside a <form data-dirty-guard="#save-status">. --}}
@props(['label' => 'Save', 'cancel' => null])
<div class="fixed inset-x-0 bottom-0 z-20 border-t border-line bg-paper/90 backdrop-blur lg:left-[17rem]">
    <div class="flex w-full items-center justify-between gap-3 px-4 py-3 sm:px-8 lg:px-12">
        <p id="save-status" class="group/save flex min-w-0 items-center gap-2 text-sm font-semibold text-ink-soft" aria-live="polite">
            <span class="size-2 shrink-0 rounded-full bg-leaf group-data-[dirty]/save:bg-saffron"></span>
            <span class="truncate group-data-[dirty]/save:hidden">No changes</span>
            <span class="hidden truncate text-ink group-data-[dirty]/save:inline">Unsaved changes</span>
        </p>
        <div class="flex shrink-0 gap-2">
            @if ($cancel)
                <a href="{{ $cancel }}" class="btn btn-ghost hidden sm:inline-flex">Cancel</a>
            @endif
            <button type="submit" class="btn btn-primary"><x-admin.icon name="check" :size="17" /> {{ $label }}</button>
        </div>
    </div>
</div>
