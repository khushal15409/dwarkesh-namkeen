<?php

namespace App\Models;

use App\Models\Concerns\RefreshesCatalogue;
use App\Models\Concerns\Translatable;
use App\Services\Catalogue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use RefreshesCatalogue, Translatable;

    /** Categories with their own drawn icon (resources/views/partials/store/sprite.blade.php). */
    private const DRAWN_ICONS = ['sev', 'gathiya', 'chevdo', 'mix', 'farsan', 'chakri', 'khakhra', 'papad', 'mithai', 'dryfruits', 'wafers', 'giftpack'];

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

    public function name(): string
    {
        return $this->tr('name');
    }

    public function imageUrl(): string
    {
        return $this->image ? asset('storage/'.$this->image) : Catalogue::placeholder('category');
    }

    /** Small round icon used in menus: the bundled thumb if there is one, else the uploaded image. */
    public function thumbUrl(): string
    {
        $bundled = 'images/categories/thumbs/'.$this->slug.'.png';

        return file_exists(public_path($bundled)) ? asset($bundled) : $this->imageUrl();
    }

    /** Symbol in the storefront icon sprite: the drawn namkeen icon, or a generic one for new categories. */
    public function iconId(): string
    {
        return in_array($this->slug, self::DRAWN_ICONS, true) ? 'dn-'.$this->slug : 'category';
    }

    public function url(): string
    {
        return route('shop', $this->slug);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
