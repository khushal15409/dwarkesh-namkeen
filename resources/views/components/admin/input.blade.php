{{-- Labelled text input. `name` is dotted (social.facebook); old input and errors follow it. --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'prefix' => null, 'icon' => null])
@php
    $id = 'f-'.str_replace('.', '-', $name);
    $error = $errors->first($name);
    $describedBy = trim(($hint ? "$id-hint " : '').($error ? "$id-error" : ''));
@endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="field-label">{{ $label }}</label>
    <div @class(['affix' => $prefix || $icon])>
        @if ($icon)
            <span><x-admin.icon :name="$icon" :size="18" /></span>
        @elseif ($prefix)
            <span>{{ $prefix }}</span>
        @endif
        <input id="{{ $id }}" name="{{ preg_replace('/\.([^.]+)/', '[$1]', $name) }}" type="{{ $type }}"
            value="{{ old($name, $value) }}"
            @if ($error) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except('class')->merge(['class' => 'control']) }}>
    </div>
    @if ($hint)
        <p id="{{ $id }}-hint" class="field-hint">{{ $hint }}</p>
    @endif
    <x-admin.error :message="$error" :id="$id.'-error'" />
</div>
