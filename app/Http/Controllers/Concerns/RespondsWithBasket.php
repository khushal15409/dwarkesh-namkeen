<?php

namespace App\Http\Controllers\Concerns;

use App\Services\Cart;
use App\Services\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Cart and wishlist actions answer a normal form post with a redirect back and a toast,
 * and the small enhancement script's fetch() with the new counts and cart drawer.
 */
trait RespondsWithBasket
{
    protected function basketResponse(Request $request, ?string $message, array $extra = []): JsonResponse|RedirectResponse
    {
        if (! $request->expectsJson()) {
            return redirect()->back(fallback: route('cart'))->with('toast', $message);
        }
        $cart = app(Cart::class)->totals();

        return response()->json([
            'message' => $message,
            'cartCount' => $cart['count'],
            'wishCount' => app(Wishlist::class)->count(),
            'drawer' => view('partials.store.cart-drawer-content', ['cart' => $cart])->render(),
        ] + $extra);
    }
}
