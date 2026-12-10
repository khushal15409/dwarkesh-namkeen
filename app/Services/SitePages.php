<?php

namespace App\Services;

use App\Models\Page;
use Illuminate\Support\Facades\Cache;

/** The About page and the policies as edited in the admin, cached until one changes. */
class SitePages
{
    private const CACHE_KEY = 'store.pages.models';

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function find(string $slug): ?Page
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => Page::query()->get()->keyBy('slug'))->get($slug);
    }
}
