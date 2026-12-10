<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RespondsWithBasket;
use App\Services\Catalogue;
use App\Services\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    use RespondsWithBasket;

    public function toggle(Request $request, Wishlist $wishlist, Catalogue $catalogue): JsonResponse|RedirectResponse
    {
        $request->validate(['id' => ['required', 'string', 'max:80']]);
        $slug = $request->string('id')->toString();
        // Unknown products can only be removed (e.g. one taken off sale since it was saved).
        abort_unless($catalogue->product($slug) || $wishlist->has($slug), 404);

        $saved = $wishlist->toggle($slug);

        return $this->basketResponse($request, __($saved ? 'dn.toast.wish' : 'dn.toast.unwish'), ['wished' => $saved]);
    }
}
