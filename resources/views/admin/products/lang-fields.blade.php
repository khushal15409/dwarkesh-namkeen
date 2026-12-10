{{-- One language of the product form ($code, $language, $optional). --}}
@php($examples = ['gu' => 'સુરતી સેવ', 'en' => 'Surti Sev', 'hi' => 'सूरती सेव'])
<x-admin.input :name="'name_'.$code" label="Product name" :value="$product->{'name_'.$code}" :required="! $optional" maxlength="120"
    :placeholder="$examples[$code]" :hint="$optional ? 'Optional. English is shown if empty.' : null" class="sm:col-span-2"
    :data-slug-source="$code === 'en' ? true : null" />
