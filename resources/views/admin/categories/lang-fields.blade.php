{{-- One language of the category form ($code, $language, $optional). --}}
@php($examples = ['gu' => 'સેવ', 'en' => 'Sev', 'hi' => 'सेव'])
<x-admin.input :name="'name_'.$code" label="Name" :value="$category->{'name_'.$code}" :required="! $optional" maxlength="80"
    :placeholder="$examples[$code]" :hint="$optional ? 'Optional. English is shown if empty.' : null" class="sm:col-span-2"
    :data-slug-source="$code === 'en' ? true : null" />
<x-admin.textarea :name="'description_'.$code" label="Product description" :value="$category->{'description_'.$code}" rows="3" maxlength="1000"
    :placeholder="$code === 'en' ? '{n} – thin, crispy sev made from gram flour.' : null" class="sm:col-span-2"
    hint="Used on every product in this category. Write {n} where the product name should appear." />
<x-admin.input :name="'ingredients_'.$code" label="Ingredients" :value="$category->{'ingredients_'.$code}" maxlength="500"
    :placeholder="$code === 'en' ? 'Gram flour, oil, salt, spices' : null" class="sm:col-span-2" />
