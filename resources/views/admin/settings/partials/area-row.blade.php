{{-- One area-charge row. `$i` is a number, or "__i__" inside the <template> (admin.js renumbers rows). --}}
@php
    $pinError = is_int($i) ? $errors->first("area_charges.$i.pincode") : null;
    $chargeError = is_int($i) ? $errors->first("area_charges.$i.charge") : null;
@endphp
<div data-repeater-row>
    <div class="flex items-start gap-2.5">
        <label class="min-w-0 flex-1">
            <input data-name="area_charges[__i__][pincode]" name="area_charges[{{ $i }}][pincode]" value="{{ $row['pincode'] ?? '' }}"
                class="control font-mono text-sm tracking-wide" inputmode="numeric" maxlength="6" placeholder="Pincode" aria-label="Pincode"
                @if ($pinError) aria-invalid="true" @endif>
        </label>
        <label class="affix w-32 shrink-0 sm:w-40">
            <span>₹</span>
            <input data-name="area_charges[__i__][charge]" name="area_charges[{{ $i }}][charge]" value="{{ $row['charge'] ?? '' }}"
                type="number" min="0" max="10000" step="1" class="control" placeholder="0" aria-label="Delivery charge"
                @if ($chargeError) aria-invalid="true" @endif>
        </label>
        <button type="button" data-repeater-remove title="Remove"
            class="grid size-11 shrink-0 place-items-center rounded-full text-ink-soft transition hover:bg-chili/10 hover:text-chili">
            <x-admin.icon name="trash" :size="18" /><span class="sr-only">Remove area charge</span>
        </button>
    </div>
    <x-admin.error :message="$pinError ?: $chargeError" />
</div>
