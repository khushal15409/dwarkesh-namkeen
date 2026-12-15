<?php

namespace App\Http\Controllers\Concerns;

use App\Services\Cart;
use App\Services\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Cart and wishlist actions answer a normal form post with a redirect back and a toast,
 * and the small enhancement script's fetch() with the new counts.
 */
trait RespondsWithBasket
{
    protected function basketResponse(Request $request, ?string $message, array $extra = []): JsonResponse|RedirectResponse
    {
        if (! $request->expectsJson()) {
            return redirect()->back(fallback: route('cart'))->with('toast', $message);
        }
        return response()->json([
            'message' => $message,
            'cartCount' => app(Cart::class)->count(),
            'wishCount' => app(Wishlist::class)->count(),
        ] + $extra);
    }
}
