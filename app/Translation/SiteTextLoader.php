<?php

namespace App\Translation;

use App\Services\SiteTexts;
use App\Services\StoreSettings;
use Illuminate\Contracts\Translation\Loader;

/**
 * Reads lang/<lang>/*.php as usual, then lays the admin's saved wording (Website text) over the storefront group
 * and fills in the store's own name and delivery city (Store settings) where the wording says :city.
 */
class SiteTextLoader implements Loader
{
    public function __construct(private Loader $files, private SiteTexts $texts) {}

    public function load($locale, $group, $namespace = null)
    {
        $lines = $this->files->load($locale, $group, $namespace);

        if ($group !== SiteTexts::GROUP || ! in_array($namespace, [null, '*'], true)) {
            return $lines;
        }

        return $this->withStoreDetails(array_replace($lines, $this->texts->overrides($locale)));
    }

    /** A renamed store replaces the translated brand; Surat keeps its translated name, any other city shows as typed. */
    private function withStoreDetails(array $lines): array
    {
        $store = app(StoreSettings::class);
        $brand = (string) $store->get('brand');
        if ($brand !== '' && $brand !== config('store.brand')) {
            $lines['brand'] = $brand;
        }

        $city = (string) $store->get('service_city');
        $city = strcasecmp($city, 'Surat') === 0 ? ($lines['co.surat'] ?? $city) : $city;

        return array_map(fn ($line) => is_string($line) ? str_replace(':city', $city, $line) : $line, $lines);
    }

    public function addNamespace($namespace, $hint)
    {
        $this->files->addNamespace($namespace, $hint);
    }

    public function addJsonPath($path)
    {
        $this->files->addJsonPath($path);
    }

    public function namespaces()
    {
        return $this->files->namespaces();
    }
}
