{{-- About page fields for one language ($code, $language, $c). --}}
@php($optional = $code === 'hi')
<x-admin.card title="Heading and story" icon="file" :description="$language.' text, top to bottom as it appears on the page.'">
    <x-admin.input :name="'title_'.$code" label="Page title" :value="$page->{'title_'.$code}" :required="! $optional" maxlength="120" class="sm:col-span-2" />
    <x-admin.input :name="'lead_'.$code" label="Headline" :value="$c['lead'] ?? ''" :required="! $optional" maxlength="200" class="sm:col-span-2" />
    <x-admin.textarea :name="'intro_'.$code" label="First paragraph" :value="$c['intro'] ?? ''" rows="3" maxlength="1000" class="sm:col-span-2" />
    <x-admin.textarea :name="'body_'.$code" label="Second paragraph" :value="$c['body'] ?? ''" rows="3" maxlength="1000" class="sm:col-span-2" />
    <x-admin.input :name="'note_'.$code" label="Small note" :value="$c['note'] ?? ''" maxlength="300" class="sm:col-span-2"
        hint="Grey line under the paragraphs. Optional." />
</x-admin.card>

<x-admin.card title="Highlights" icon="tag" description="The four short labels in the row of pictures under the story.">
    @foreach ([0, 1, 2, 3] as $i)
        <x-admin.input :name="'values_'.$code.'.'.$i" :label="'Highlight '.($i + 1)" :value="$c['values'][$i] ?? ''" :required="! $optional" maxlength="40" />
    @endforeach
</x-admin.card>
