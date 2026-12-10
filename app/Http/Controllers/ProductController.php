<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Catalogue;
use Illuminate\Http\Response;

/** /product/{slug} */
class ProductController extends Controller
{
    public function show(Catalogue $catalogue, string $slug): Response
    {
        $product = $catalogue->product($slug);
        if (! $product) {
            return response()->view('pages.product', ['product' => null, 'related' => collect()], 404);
        }

        // Same category first, then the rest of the shop.
        $others = $catalogue->products()->reject(fn (Product $p) => $p->is($product));
        [$sameCat, $rest] = $others->partition(fn (Product $p) => $p->category_id === $product->category_id);

        return response()->view('pages.product', [
            'product' => $product,
            'related' => $sameCat->concat($rest)->take(8),
        ]);
    }
}
