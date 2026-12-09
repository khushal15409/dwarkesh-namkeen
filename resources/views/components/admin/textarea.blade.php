@props(['name', 'label', 'value' => null, 'hint' => null, 'rows' => 3])
@php
    $id = 'f-'.str_replace('.', '-', $name);
    $error = $errors->first($name);
@endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="field-label">{{ $label }}</label>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @if ($error) aria-invalid="true" @endif
        @if ($hint) aria-describedby="{{ $id }}-hint" @endif
        {{ $attributes->except('class')->merge(['class' => 'control']) }}>{{ old($name, $value) }}</textarea>
    @if ($hint)
        <p id="{{ $id }}-hint" class="field-hint">{{ $hint }}</p>
    @endif
    <x-admin.error :message="$error" />
</div>
