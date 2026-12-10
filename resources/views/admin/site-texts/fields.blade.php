{{-- One language of a Website text group ($code, $fields, $defaults, $saved). Empty = the built-in wording, shown as the placeholder. --}}
@foreach ($fields as $key => $label)
    <x-admin.input :name="'texts.'.str_replace('.', '~', $key).'.'.$code" :label="$label" maxlength="500" :lang="$code"
        :value="$saved[$code][$key] ?? null" :placeholder="$defaults[$code][$key] ?? ''" @class(['sm:col-span-2' => mb_strlen($defaults['en'][$key] ?? '') > 40]) />
@endforeach
