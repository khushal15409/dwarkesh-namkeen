<?php

namespace App\Support;

/** Storefront languages. Gujarati is the default; the choice lives in the session and a cookie. */
class Locale
{
    public const LANGS = ['gu', 'en', 'hi'];

    public const DEFAULT = 'gu';

    public const SESSION_KEY = 'locale';

    public const COOKIE = 'dn_lang';

    /** og:locale / date locale per language */
    public const REGIONS = ['gu' => 'gu_IN', 'en' => 'en_IN', 'hi' => 'hi_IN'];

    public static function isSupported(?string $lang): bool
    {
        return in_array($lang, self::LANGS, true);
    }
}
