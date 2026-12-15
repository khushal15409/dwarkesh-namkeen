{{-- On/off switch row. Sends 0 when off, 1 when on. --}}
@props(['name', 'label', 'hint' => null, 'checked' => false, 'disabled' => false])
<label {{ $attributes->class(['cursor-not-allowed opacity-60' => $disabled, 'cursor-pointer hover:border-ink-soft/40' => ! $disabled])->merge(['class' => 'flex items-start justify-between gap-5 rounded-field border border-line p-4 transition']) }}>
    <span>
        <span class="block text-sm font-semibold">{{ $label }}</span>
        @if ($hint)
            <span class="field-hint block">{{ $hint }}</span>
        @endif
    </span>
    @unless ($disabled)
        <input type="hidden" name="{{ $name }}" value="0">
    @endunless
    <input type="checkbox" name="{{ $name }}" value="1" class="peer sr-only" @checked(old($name, $checked)) @disabled($disabled)>
    <span aria-hidden="true"
        class="relative mt-0.5 h-7 w-12 shrink-0 rounded-full bg-line transition duration-200 peer-checked:bg-leaf peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-saffron
               after:absolute after:top-1 after:left-1 after:size-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:duration-200 after:ease-snap peer-checked:after:translate-x-5"></span>
</label>
