<?php

namespace App\Models;

use App\Models\Concerns\RefreshesCatalogue;
use App\Models\Concerns\Translatable;
use App\Services\Catalogue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use RefreshesCatalogue, Translatable;

    /** Pack sizes the storefront supports (grams); labels live in lang/<lang>/dn.php as w.<grams>. */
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

    /** Selling price of one pack, rounded to whole rupees. */
    public function packPrice(int $weight): int
    {
        return (int) round($this->price_per_kg * $weight / 1000);
    }

    public function packMrp(int $weight): int
    {
        return (int) round($this->mrp_per_kg * $weight / 1000);
    }

    /** Discount on the MRP in whole percent, 0 when there is none. */
    public function offPercent(int $weight): int
    {
        $mrp = $this->packMrp($weight);
        $sell = $this->packPrice($weight);

        return $mrp > $sell ? (int) round(($mrp - $sell) * 100 / $mrp) : 0;
    }

    /** Pack shown first: the first one in stock, else the first one sold. */
    public function firstWeight(): int
    {
        foreach ($this->weights as $w) {
            if ($this->stockFor($w) > 0) {
                return (int) $w;
            }
        }

        return (int) ($this->weights[0] ?? self::WEIGHTS[0]);
    }

    /** weight => prices and stock, read by the script that swaps a card's price when the pack changes. */
    public function packs(): array
    {
        $packs = [];
        foreach ($this->weights as $w) {
            $packs[$w] = ['sell' => $this->packPrice($w), 'mrp' => $this->packMrp($w), 'off' => $this->offPercent($w), 'stock' => $this->stockFor($w)];
        }

        return $packs;
    }

    public function sells(int $weight): bool
    {
        return in_array($weight, array_map('intval', $this->weights), true);
    }

    public function name(): string
    {
        return $this->tr('name');
    }

    /** The category text with the product name filled in ({n} in the admin text). */
    public function description(): string
    {
        return str_replace('{n}', $this->name(), $this->category?->tr('description') ?? '');
    }

    public function ingredients(): string
    {
        return $this->category?->tr('ingredients') ?? '';
    }

    public function imageUrl(): string
    {
        return $this->image ? asset('storage/'.$this->image) : Catalogue::placeholder('product');
    }

    public function url(): string
    {
        return route('product', $this->slug);
    }
}
