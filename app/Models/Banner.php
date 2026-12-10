<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use App\Services\Catalogue;
use App\Services\SiteContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use Translatable;

    /** placement => [label, colour tones it may use] */
    public const PLACEMENTS = [
        'hero' => ['Hero slides', ['cream', 'red', 'gold']],
        'promo' => ['Promo cards', ['green', 'red']],
    ];

    /** The promo row on the home page has room for this many cards. */
    public const PROMO_SLOTS = 3;

    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    protected static function booted(): void
    {
        static::saved(fn () => SiteContent::flush());
        static::deleted(fn () => SiteContent::flush());
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function imageUrl(): string
    {
        return match (true) {
            ! $this->image => Catalogue::placeholder('banner'),
            str_starts_with($this->image, 'images/') => asset($this->image), // artwork that ships with the site
            default => asset('storage/'.$this->image),
        };
    }

    /** The link as typed: a path on this site (/shop/sev) or a full address. */
    public function href(): string
    {
        return $this->link ? (str_starts_with($this->link, '/') ? url($this->link) : $this->link) : route('shop');
    }

    /** Points, one per line, in the current language. */
    public function points(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->tr('points')))));
    }
}
