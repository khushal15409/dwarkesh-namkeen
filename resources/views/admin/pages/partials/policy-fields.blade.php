{{-- Policy fields for one language ($code, $language, $c). --}}
@php($optional = $code === 'hi')
<x-admin.card title="Heading" icon="file" :description="$language.' title, also used in the side menu of every policy page.'">
    <x-admin.input :name="'title_'.$code" label="Policy title" :value="$page->{'title_'.$code}" :required="! $optional" maxlength="120" class="sm:col-span-2" />
    <x-admin.textarea :name="'note_'.$code" label="Notice" :value="$c['note'] ?? ''" rows="2" maxlength="300" class="sm:col-span-2"
        hint="Yellow box above the points. Leave empty to hide it." />
</x-admin.card>

<x-admin.card title="Points" icon="check" description="Each line becomes one ticked point on the page.">
    <x-admin.textarea :name="'points_'.$code" label="Points, one per line" :value="implode(PHP_EOL, $c['points'] ?? [])" rows="9" maxlength="5000"
        :required="! $optional" class="sm:col-span-2" />
</x-admin.card>
