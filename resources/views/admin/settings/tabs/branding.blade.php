@php($stored = fn (string $key) => $s[$key] ? asset('storage/'.$s[$key]) : null)
<x-admin.card title="Logo & icons" icon="image" description="Leave empty to keep the current logo and icon.">
    <x-admin.image-upload name="logo" label="Logo (header and footer)" :current="$stored('logo')" :fallback="asset('images/logo.png')" />
    <x-admin.image-upload name="favicon" label="Favicon (browser tab, square)" :current="$stored('favicon')" :fallback="asset('images/favicon.png')" />
    <x-admin.image-upload name="og_image" label="Share image (WhatsApp, Facebook previews, 1200 × 630)" :current="$stored('og_image')" :fallback="asset('images/og-image.png')" />
</x-admin.card>

<x-admin.lang-tabs title="Search engines" icon="search" view="admin.settings.partials.seo-fields" :with="['s' => $s]" :optional="['en', 'hi']"
    description="Default description and keywords for pages without their own. Empty uses the built-in text." />
