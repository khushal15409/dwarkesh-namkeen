<?php

namespace App\Services;

use App\Models\Category;
use App\Models\HomeSectionItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

/** Live categories and products for the storefront, cached until the admin changes them. */
class Catalogue
{
    private const CACHE_KEY = 'store.catalogue.models';

    /** @var array{categories: Collection<int, Category>, products: Collection<int, Product>, sections: array<string, list<string>>}|null */
    private ?array $data = null;

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        app()->forgetInstance(self::class); // the per-request copy, if one was read already
    }

    /** Fallback picture when an admin has not uploaded one (`category`, `product` or `blog`). */
    public static function placeholder(string $kind): string
    {
        return asset(str_replace(' ', '%20', config('admin.placeholder_images.'.$kind)));
    }

    /** @return Collection<int, Category> */
    public function categories(): Collection
    {
        return $this->data()['categories'];
    }

    /** @return Collection<int, Product> each with its category loaded */
    public function products(): Collection
    {
        return $this->data()['products'];
    }

    public function category(?string $slug): ?Category
    {
        return $slug ? $this->categories()->firstWhere('slug', $slug) : null;
    }

    public function product(?string $slug): ?Product
    {
        return $slug ? $this->products()->firstWhere('slug', $slug) : null;
    }

    /** Home page picks for one section, in the admin's order. @return Collection<int, Product> */
    public function section(string $section): Collection
    {
        $bySlug = $this->products()->keyBy('slug');

        return Collection::make($this->data()['sections'][$section] ?? [])
            ->map(fn (string $slug) => $bySlug->get($slug))
            ->filter()
            ->values();
    }

    /** Slugs per home section, for checks and tests. @return array<string, list<string>> */
    public function sections(): array
    {
        return $this->data()['sections'];
    }

    private function data(): array
    {
        return $this->data ??= Cache::rememberForever(self::CACHE_KEY, fn () => $this->build());
    }

    private function build(): array
    {
        $categories = Category::query()->where('is_active', true)->ordered()->get();

        $products = Product::query()
            ->where('is_active', true)
            ->whereIn('category_id', $categories->pluck('id'))
            ->ordered()
            ->get();
        $byId = $categories->keyBy('id');
        $products->each(fn (Product $p) => $p->setRelation('category', $byId[$p->category_id]));

        $live = $products->pluck('slug', 'id')->all();
        $sections = array_fill_keys(array_keys(HomeSectionItem::SECTIONS), []);
        foreach (HomeSectionItem::query()->orderBy('position')->get(['section', 'product_id']) as $item) {
            if (isset($live[$item->product_id], $sections[$item->section])) {
                $sections[$item->section][] = $live[$item->product_id];
            }
        }

        return ['categories' => $categories, 'products' => $products, 'sections' => $sections];
    }
}
