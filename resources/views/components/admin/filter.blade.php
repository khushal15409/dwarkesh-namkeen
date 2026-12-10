{{-- One field inside x-admin.list-toolbar's filters slot. The label shows in the filter panel; inline it is read by screen readers only. --}}
@props(['label'])
<label {{ $attributes->merge(['class' => 'tb-field']) }}>
    <span class="tb-label">{{ $label }}</span>
    {{ $slot }}
</label>
