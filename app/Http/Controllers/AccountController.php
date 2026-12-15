<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\ProfileRequest;
use App\Models\Order;
use App\Services\Wishlist;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** /account: login / register for guests; profile, address, orders and wishlist for customers. */
class AccountController extends Controller
{
    public function show(Request $request, Wishlist $wishlist): View
    {
        $user = $request->user();
        $orders = $user
            ? $user->orders()->with('items')->latest()->take(20)->get()
            : Order::query()->with('items')->whereNull('user_id')
                ->whereIn('number', $request->session()->get(CheckoutController::GUEST_ORDERS, []))->latest()->get();

        return view('pages.account', ['user' => $user, 'orders' => $orders, 'wishlist' => $wishlist->products()]);
    }

    public function update(ProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return back()->with('toast', __('dn.acc.saved'));
    }

    public function password(ChangePasswordRequest $request): RedirectResponse
    {
        $request->user()->forceFill(['password' => $request->validated('password'), 'remember_token' => Str::random(60)])->save();
        $request->session()->regenerate();

        return redirect()->route('account', ['tab' => 'security'])->with('toast', __('dn.acc.pw.saved'));
    }
}
