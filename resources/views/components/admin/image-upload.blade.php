{{-- Image picker with live preview. `current` is the saved image URL; ticking "remove" clears it on save. --}}
@props(['name' => 'image', 'label' => 'Image', 'current' => null, 'fallback' => null])
@php($error = $errors->first($name))
<div {{ $attributes->merge(['class' => 'sm:col-span-2']) }} data-image-upload>
    <p class="field-label">{{ $label }}</p>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center xl:flex-col xl:items-start">
        <div class="grid size-28 shrink-0 place-items-center overflow-hidden rounded-2xl border border-line bg-paper">
            <img data-preview src="{{ $current ?? $fallback }}" alt="" class="size-full object-cover" @if (! ($current ?? $fallback)) hidden @endif>
        </div>
        <div class="min-w-0 flex-1">
            <label class="btn cursor-pointer border border-line bg-white text-ink hover:border-ink-soft/40">
                <x-admin.icon name="upload" :size="17" /> {{ $current ? 'Replace image' : 'Upload image' }}
                <input type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" class="sr-only"
                    @if ($error) aria-invalid="true" @endif>
            </label>
            <p class="field-hint" data-file-name>JPG, PNG or WebP, up to 2 MB. Square images look best.</p>
            @if ($current)
                <label class="mt-2 inline-flex min-h-11 cursor-pointer items-center gap-2.5 text-sm text-ink-soft">
                    <input type="checkbox" name="remove_{{ $name }}" value="1" class="size-5 rounded accent-chili"> Remove current image
                </label>
            @endif
            <x-admin.error :message="$error" />
        </div>
    </div>
</div>
