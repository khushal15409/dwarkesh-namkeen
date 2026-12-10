<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use App\Services\SitePages;
use Illuminate\Database\Eloquent\Model;

/** One of the fixed storefront pages: the About page or a policy. */
class Page extends Model
{
    use Translatable;

    /** slug => storefront path, in the order the admin lists them */
    public const PAGES = [
        'about' => 'about',
        'privacy' => 'privacy-policy',
        'terms' => 'terms-conditions',
        'shipping' => 'shipping-policy',
        'refund' => 'refund-policy',
    ];

    public const LANGS = ['gu', 'en', 'hi'];

    protected $fillable = [
        'slug', 'title_gu', 'title_en', 'title_hi',
        'content_gu', 'content_en', 'content_hi',
    ];

    protected function casts(): array
    {
        return ['content_gu' => 'array', 'content_en' => 'array', 'content_hi' => 'array'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => SitePages::flush());
        static::deleted(fn () => SitePages::flush());
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isAbout(): bool
    {
        return $this->slug === 'about';
    }

    public function url(): string
    {
        return self::PAGES[$this->slug];
    }

    /** One content field in the current language, falling back to English, then Gujarati. */
    public function text(string $key): mixed
    {
        foreach (array_unique([app()->getLocale(), 'en', 'gu']) as $lang) {
            $value = $this->contentFor($lang)[$key] ?? null;
            if (filled($value)) {
                return $value;
            }
        }

        return null;
    }

    /** Content for one language, never null. */
    public function contentFor(string $lang): array
    {
        return $this->{'content_'.$lang} ?? [];
    }
}
