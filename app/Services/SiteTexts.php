<?php

namespace App\Services;

use App\Models\SiteText;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;

/** Storefront wording the admin changed (Website text). Keys are dn.php keys; the editable ones are listed in config/site-texts.php. */
class SiteTexts
{
    public const GROUP = 'dn';

    private const CACHE_KEY = 'store.site_texts';

    /** @return array<string, string> key => text, only the filled ones */
    public function overrides(string $locale): array
    {
        return $this->all()[$locale] ?? [];
    }

    /** @return array<string, array<string, string>> locale => key => text */
    public function all(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, fn () => SiteText::query()->get()
                ->reduce(function (array $carry, SiteText $row) {
                    foreach (['gu', 'en', 'hi'] as $lang) {
                        if (filled($row->{$lang})) {
                            $carry[$lang][$row->key] = $row->{$lang};
                        }
                    }

                    return $carry;
                }, []));
        } catch (QueryException) {
            return []; // table not migrated yet
        }
    }

    /** Saves the given keys; an empty language falls back to the built-in wording. */
    public function save(array $values): void
    {
        foreach ($values as $key => $langs) {
            $langs = array_map(fn ($v) => filled($v) ? trim((string) $v) : null, $langs);
            array_filter($langs)
                ? SiteText::query()->updateOrCreate(['key' => $key], $langs)
                : SiteText::query()->where('key', $key)->delete();
        }
        $this->flush();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        app('translator')->setLoaded([]);
    }
}
