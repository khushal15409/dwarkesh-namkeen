<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

/**
 * Active categories and products in the shapes public/js expects:
 * DN.categories, DN.products and the I18N keys cat.*, desc.*, ing.*.
 */
class Catalogue
{
    private const CACHE_KEY = 'store.catalogue';

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** @return array{categories: list<array>, products: list<array>, i18n: array<string, list<string>>} */
    public function forStorefront(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => $this->build());
    }

    private function build(): array
    {
        $categories = Category::query()->where('is_active', true)->ordered()->get();

        $products = Product::query()
            ->where('is_active', true)
            ->whereIn('category_id', $categories->pluck('id'))
            ->ordered()
            ->get(['id', 'category_id', 'slug', 'name_gu', 'name_en', 'name_hi', 'price_per_kg', 'mrp_per_kg', 'weights', 'stock', 'image', 'is_offer']);

        $slugs = $categories->pluck('slug', 'id');
        $i18n = [];
        foreach ($categories as $c) {
            $i18n['cat.'.$c->slug] = [$c->name_gu, $c->name_en, (string) $c->name_hi];
            $i18n['desc.'.$c->slug] = [(string) $c->description_gu, (string) $c->description_en, (string) $c->description_hi];
            $i18n['ing.'.$c->slug] = [(string) $c->ingredients_gu, (string) $c->ingredients_en, (string) $c->ingredients_hi];
        }

        return [
            'categories' => $categories->map(fn (Category $c) => [
                'id' => $c->slug,
                'img' => self::imageUrl($c->image),
                'thumb' => $this->categoryThumb($c),
            ])->values()->all(),
            'products' => $products->map(fn (Product $p) => [
                'id' => $p->slug,
                'cat' => $slugs[$p->category_id],
                'n' => [$p->name_gu, $p->name_en, (string) $p->name_hi],
                'kg' => $p->price_per_kg,
                'mrpKg' => $p->mrp_per_kg,
                'weights' => array_values($p->weights),
                'stock' => (object) $p->stock,
                'offer' => $p->is_offer ? 1 : 0,
                'img' => self::imageUrl($p->image),
            ])->values()->all(),
            'i18n' => $i18n,
        ];
    }

    /** Relative URL, like the storefront's own image paths (every page sits at the site root). */
    public static function imageUrl(?string $path): ?string
    {
        return $path ? 'storage/'.$path : null;
    }

    /** Small icon next to the category name on product pages: the bundled thumb if one exists. */
    private function categoryThumb(Category $c): ?string
    {
        $bundled = 'images/categories/thumbs/'.$c->slug.'.png';

        return file_exists(public_path($bundled)) ? $bundled : self::imageUrl($c->image);
    }
}
