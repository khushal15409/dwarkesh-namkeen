@props(['message' => null, 'id' => null])
@if ($message)
    <p @if ($id) id="{{ $id }}" @endif class="field-error" role="alert">
        <x-admin.icon name="alert" :size="14" class="mt-px" />{{ $message }}
    </p>
@endif
