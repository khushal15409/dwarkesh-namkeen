{{-- Edit + delete buttons for a list row. Delete asks in the shared confirm dialog. --}}
<div class="flex justify-end gap-1">
    <a href="{{ $edit }}" title="Edit" class="grid size-11 place-items-center rounded-full text-ink-soft transition hover:bg-saffron/10 hover:text-saffron">
        <x-admin.icon name="edit" :size="18" /><span class="sr-only">Edit {{ $name }}</span>
    </a>
    <form method="POST" action="{{ $delete }}" data-confirm="“{{ $name }}” will be deleted. This cannot be undone.">
        @csrf
        @method('DELETE')
        <button type="submit" title="Delete" class="grid size-11 place-items-center rounded-full text-ink-soft transition hover:bg-chili/10 hover:text-chili">
            <x-admin.icon name="trash" :size="18" /><span class="sr-only">Delete {{ $name }}</span>
        </button>
    </form>
</div>
