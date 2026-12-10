<?php

namespace App\Models\Concerns;

/** Reads `<field>_gu|_en|_hi` columns in the current language, falling back to English, then Gujarati. */
trait Translatable
{
    public function tr(string $field): string
    {
        foreach (array_unique([app()->getLocale(), 'en', 'gu']) as $lang) {
            $value = $this->getAttribute($field.'_'.$lang);
            if (filled($value)) {
                return (string) $value;
            }
        }

        return '';
    }
}
