<?php

namespace App\Models;

use App\Models\Concerns\RefreshesCatalogue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use RefreshesCatalogue;

    /** Pack sizes the storefront supports (grams); labels live in js/i18n.js as w.<grams>. */
    public const WEIGHTS = [250, 500, 1000];

    /** A pack at or below this count is flagged as low stock in the admin. */
    public const LOW_STOCK = 5;

    protected $fillable = [
        'category_id', 'slug', 'name_gu', 'name_en', 'name_hi',
        'price_per_kg', 'mrp_per_kg', 'weights', 'stock',
        'image', 'is_offer', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'weights' => 'array',
            'stock' => 'array',
            'price_per_kg' => 'integer',
            'mrp_per_kg' => 'integer',
            'is_offer' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function stockFor(int $weight): int
    {
        return (int) ($this->stock[$weight] ?? 0);
    }

    /** Selling price of one pack, rounded the same way as DN.price() in public/js/data.js. */
    public function packPrice(int $weight): int
    {
        return (int) round($this->price_per_kg * $weight / 1000);
    }
}
