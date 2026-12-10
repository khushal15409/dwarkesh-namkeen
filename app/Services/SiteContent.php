<?php

namespace App\Services;

use App\Models\Banner;
use App\Models\Faq;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/** Admin-managed home page banners and contact page FAQs, cached until the admin saves. */
class SiteContent
{
    private const CACHE_KEY = 'store.site_content';

    /** @return Collection<int, Banner> live banners of one placement, in order */
    public function banners(string $placement): Collection
    {
        $banners = $this->data()['banners']->where('placement', $placement)->values();

        return $placement === 'promo' ? $banners->take(Banner::PROMO_SLOTS) : $banners;
    }

    /** @return Collection<int, Faq> */
    public function faqs(): Collection
    {
        return $this->data()['faqs'];
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    private function data(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => [
            'banners' => Banner::query()->where('is_active', true)->ordered()->get(),
            'faqs' => Faq::query()->where('is_active', true)->ordered()->get(),
        ]);
    }
}
