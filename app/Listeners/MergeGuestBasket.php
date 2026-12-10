<?php

namespace App\Listeners;

use App\Models\User;
use App\Services\Cart;
use App\Services\Wishlist;
use Illuminate\Auth\Events\Login;

/** A customer who shopped as a guest keeps their cart and wishlist after logging in. */
class MergeGuestBasket
{
    public function __construct(private Cart $cart, private Wishlist $wishlist) {}

    public function handle(Login $event): void
    {
        if ($event->guard !== 'web' || ! $event->user instanceof User) {
            return;
        }
        $this->cart->mergeGuestInto($event->user);
        $this->wishlist->mergeGuestInto($event->user);
    }
}
