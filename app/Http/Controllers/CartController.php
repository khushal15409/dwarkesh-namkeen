<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RespondsWithBasket;
use App\Http\Requests\CartItemRequest;
use App\Services\Cart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    use RespondsWithBasket;

    public function show(Cart $cart): View
    {
        return view('pages.cart', ['cart' => $cart->totals()]);
    }

    public function store(CartItemRequest $request, Cart $cart): JsonResponse|RedirectResponse
    {
        $limit = $cart->add($request->product(), $request->weight(), $request->quantity());

        return $this->basketResponse($request, $this->stockMessage($limit) ?? __('dn.toast.added'), ['ok' => $limit === null]);
    }

    public function update(CartItemRequest $request, Cart $cart): JsonResponse|RedirectResponse
    {
        $limit = $cart->update($request->string('id')->toString(), $request->weight(), $request->quantity());

        return $this->basketResponse($request, $this->stockMessage($limit));
    }

    public function destroy(Request $request, Cart $cart): JsonResponse|RedirectResponse
    {
        $cart->clear();

        return $this->basketResponse($request, null);
    }

    /** Saves the delivery pincode and goes back (keeping what was typed on the checkout form). */
    public function pincode(Request $request, Cart $cart): RedirectResponse
    {
        $request->merge(['pincode' => preg_replace('/\D/', '', (string) $request->input('pincode'))]);
        $request->validate(['pincode' => ['required', 'digits:6']], ['pincode.*' => __('dn.pin.invalid')]);
        $cart->setPincode($request->input('pincode'));

        return redirect()->back(fallback: route('cart'))->withInput();
    }

    private function stockMessage(?int $limit): ?string
    {
        return match (true) {
            $limit === null => null,
            $limit === 0 => __('dn.card.out'),
            default => __('dn.toast.stock', ['n' => $limit]),
        };
    }
}
