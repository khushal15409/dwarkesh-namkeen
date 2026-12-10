<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Catalogue;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/** /shop and /shop/{category}, with ?q=&sort=&offers= — the product list with its category menu. */
class ShopController extends Controller
{
    public const SORTS = ['' => 'sort.def', 'lo' => 'sort.lo', 'hi' => 'sort.hi', 'az' => 'sort.az'];

    public function index(Request $request, Catalogue $catalogue, ?string $category = null): View|RedirectResponse|Response
    {
        // The header search sends the category as ?cat=; it belongs in the path.
        if (($cat = $this->param($request, 'cat')) !== '') {
            return redirect()->route('shop', ['category' => $cat] + $request->except('cat'));
        }
        if ($category !== null && ! ($category = $catalogue->category($category))) {
            return app(PageController::class)->notFound();
        }
        $q = Str::limit(trim($this->param($request, 'q')), 100, '');
        $offers = $this->param($request, 'offers') !== '';
        $sort = array_key_exists($s = $this->param($request, 'sort'), self::SORTS) ? $s : '';

        $products = $this->sort($this->filter($catalogue->products(), $category?->slug, $q, $offers), $sort);

        $title = match (true) {
            $q !== '' => __('dn.shop.search', ['q' => $q]),
            $offers => __('dn.shop.offers'),
            $category !== null => $category->name(),
            default => __('dn.shop.title'),
        };

        return view('pages.shop', [
            'title' => $title,
            'products' => $products,
            'category' => $category,
            'q' => $q,
            'offers' => $offers,
            'sort' => $sort,
            'categories' => $catalogue->categories(),
            'counts' => $catalogue->products()->countBy('category_id'),
            'total' => $catalogue->products()->count(),
        ]);
    }

    /** Search covers the name in every language, the slug and the category name shown. */
    private function filter(Collection $products, ?string $cat, string $q, bool $offers): Collection
    {
        return $products
            ->when($cat, fn ($c) => $c->filter(fn (Product $p) => $p->category->slug === $cat))
            ->when($offers, fn ($c) => $c->filter(fn (Product $p) => $p->is_offer))
            ->when($q !== '', fn ($c) => $c->filter(fn (Product $p) => collect([$p->name_gu, $p->name_en, $p->name_hi, $p->slug, $p->category->name()])
                ->contains(fn ($text) => $text && mb_stripos($text, $q) !== false)))
            ->values();
    }

    private function sort(Collection $products, string $sort): Collection
    {
        return match ($sort) {
            'lo' => $products->sortBy('price_per_kg')->values(),
            'hi' => $products->sortByDesc('price_per_kg')->values(),
            'az' => $products->sortBy(fn (Product $p) => $p->name(), SORT_NATURAL | SORT_FLAG_CASE)->values(),
            default => $products,
        };
    }

    private function param(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? $value : '';
    }
}
