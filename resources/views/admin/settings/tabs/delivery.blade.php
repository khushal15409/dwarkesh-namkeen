@php
    $areaRows = old('area_charges', $s['area_charges']);
    $pincodeError = $errors->first('pincodes') ?: $errors->first('pincodes.*');
@endphp

<x-admin.card title="Order rules" icon="rupee" description="Checkout blocks orders below the minimum.">
    <x-admin.input name="min_order" label="Minimum order" type="number" prefix="₹" :value="$s['min_order']"
        min="0" max="100000" step="1" required hint="Product total, before delivery." />
    <x-admin.input name="delivery_charge" label="Delivery charge" type="number" prefix="₹" :value="$s['delivery_charge']"
        min="0" max="10000" step="1" required hint="Default for every pincode." />
</x-admin.card>

<x-admin.card title="Delivery area" icon="pin" description="Only these pincodes can place an order.">
    <x-admin.input name="service_city" label="Delivery city" :value="$s['service_city']" required maxlength="60" class="sm:col-span-2" />
    <div class="sm:col-span-2">
        <div class="flex items-baseline justify-between gap-3">
            <label for="f-service-pincodes" class="field-label">Delivery pincodes</label>
            <output data-pincode-count="f-service-pincodes" class="text-xs font-semibold text-ink-soft data-[bad]:text-chili"></output>
        </div>
        <textarea id="f-service-pincodes" name="service_pincodes" class="control font-mono text-sm tracking-wide" rows="4"
            inputmode="numeric" aria-describedby="f-service-pincodes-hint"
            @if ($pincodeError) aria-invalid="true" @endif>{{ old('service_pincodes', implode(', ', $s['service_pincodes'])) }}</textarea>
        <p id="f-service-pincodes-hint" class="field-hint">Separate with commas, spaces or new lines. Duplicates are removed.</p>
        <x-admin.error :message="$pincodeError" />
    </div>
</x-admin.card>

<x-admin.card title="Area-wise charges" icon="map" description="Override the delivery charge for specific pincodes, e.g. far areas." data-repeater>
    <div class="sm:col-span-2">
        <div data-repeater-list class="grid gap-2.5">
            @foreach ($areaRows as $i => $row)
                @include('admin.settings.partials.area-row', ['i' => $i, 'row' => $row])
            @endforeach
        </div>
        <p data-repeater-empty class="flex items-center gap-3 rounded-field border border-dashed border-line bg-paper/50 px-4 py-4 text-sm text-ink-soft">
            <x-admin.icon name="map" :size="18" class="text-ink-soft/60" />
            No overrides. Every pincode pays the default charge.
        </p>
        <template>@include('admin.settings.partials.area-row', ['i' => '__i__', 'row' => []])</template>

        <button type="button" data-repeater-add
            class="btn mt-3 w-full border border-dashed border-saffron/40 text-saffron hover:border-saffron hover:bg-saffron/5 sm:w-auto">
            <x-admin.icon name="plus" :size="17" /> Add area charge
        </button>
    </div>
</x-admin.card>
