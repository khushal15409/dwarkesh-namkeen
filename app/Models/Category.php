<?php

namespace App\Models;

use App\Models\Concerns\RefreshesCatalogue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use RefreshesCatalogue;

    protected $fillable = [
        'slug', 'name_gu', 'name_en', 'name_hi',
        'description_gu', 'description_en', 'description_hi',
        'ingredients_gu', 'ingredients_en', 'ingredients_hi',
        'image', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
