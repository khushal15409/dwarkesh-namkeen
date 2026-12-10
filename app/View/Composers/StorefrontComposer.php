<?php

namespace App\View\Composers;

use App\Services\Cart;
use App\Services\Catalogue;
use App\Services\StoreSettings;
use App\Services\Wishlist;
use Illuminate\View\View;

/** Data every storefront page shows in its header, menus, cart drawer and footer. */
class StorefrontComposer
{
    public function __construct(
        private Catalogue $catalogue,
        private StoreSettings $store,
        private Cart $cart,
        private Wishlist $wishlist,
    ) {}

    public function compose(View $view): void
    {
        $view->with([
            'store' => $this->store,
            'categories' => $this->catalogue->categories(),
            'cart' => $view->getData()['cart'] ?? $this->cart->totals(),
            'wishCount' => $this->wishlist->count(),
        ]);
    }
}
