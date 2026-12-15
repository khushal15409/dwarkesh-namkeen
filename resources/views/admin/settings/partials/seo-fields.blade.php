{{-- One language of the default SEO text ($code, $s). --}}
@php($key = 'seo.'.$code.'.description')
<div class="sm:col-span-2">
    <label for="f-seo-{{ $code }}-description" class="field-label">Meta description</label>
    <textarea id="f-seo-{{ $code }}-description" name="seo[{{ $code }}][description]" rows="3" maxlength="300" class="control"
        aria-describedby="f-seo-{{ $code }}-hint" @error($key) aria-invalid="true" @enderror>{{ old($key, $s['seo'][$code]['description'] ?? '') }}</textarea>
    <p id="f-seo-{{ $code }}-hint" class="field-hint">About 150 characters reads best in Google results.</p>
    <x-admin.error :message="$errors->first($key)" />
</div>
<x-admin.input :name="'seo.'.$code.'.keywords'" label="Keywords" :value="$s['seo'][$code]['keywords'] ?? ''" maxlength="300"
    placeholder="namkeen, sev, gathiya" hint="Separate with commas." class="sm:col-span-2" />
