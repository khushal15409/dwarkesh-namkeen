<?php

namespace App\Translation;

use App\Services\SiteTexts;
use Illuminate\Contracts\Translation\Loader;

/**
 * Reads lang/<lang>/*.php as usual, then lays the admin's saved wording (Website text) over the storefront group.
 */
class SiteTextLoader implements Loader
{
    public function __construct(private Loader $files, private SiteTexts $texts) {}

    public function load($locale, $group, $namespace = null)
    {
        $lines = $this->files->load($locale, $group, $namespace);

        return $group === SiteTexts::GROUP && in_array($namespace, [null, '*'], true)
            ? array_replace($lines, $this->texts->overrides($locale))
            : $lines;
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
