<x-admin.card title="Social profiles" icon="share" description="Paste full profile links. Footer icons appear only for links you add.">
    @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'twitter' => 'X (Twitter)'] as $key => $label)
        <x-admin.input :name="'social.'.$key" :label="$label" type="url" :icon="$key" :value="$s['social'][$key] ?? ''" placeholder="https://" />
    @endforeach
</x-admin.card>
