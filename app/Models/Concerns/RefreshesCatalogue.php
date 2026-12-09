<?php

namespace App\Models\Concerns;

use App\Services\Catalogue;

/** Clears the cached storefront catalogue whenever the model changes. */
trait RefreshesCatalogue
{
    protected static function bootRefreshesCatalogue(): void
    {
        static::saved(fn () => Catalogue::flush());
        static::deleted(fn () => Catalogue::flush());
    }
}
