<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutRejected;
use App\Http\Requests\PlaceOrderRequest;
use App\Models\Order;
use App\Models\User;
use App\Services\Cart;
use App\Services\Catalogue;
use App\Services\OrderMailer;
use App\Services\OrderService;
use App\Services\StoreSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /** Session keys: this checkout's idempotency key, the last order placed, and this browser's orders. */
    public const KEY = 'checkout_key';

    public const LAST_ORDER = 'last_order';

    public const GUEST_ORDERS = 'guest_orders';

    public function show(Request $request, Cart $cart, StoreSettings $settings): View
    {
        // One key per checkout, kept until an order is placed, so a double submit cannot order twice.
        $key = $request->session()->get(self::KEY) ?? tap((string) Str::uuid(), fn ($k) => $request->session()->put(self::KEY, $k));

        return view('pages.checkout', [
            'cart' => $cart->totals(), 'key' => $key, 'user' => $request->user(), 'methods' => $settings->paymentMethods(),
        ]);
    }

    public function store(PlaceOrderRequest $request, Cart $cart, OrderService $orders, OrderMailer $mailer): RedirectResponse
    {
        $items = $cart->orderItems();
        if ($items === []) {
            return redirect()->route('checkout');
        }
        $cart->setPincode($request->validated('pincode'));
        $user = $request->user();

        try {
            [$order, $created] = $orders->place($request->validated() + ['items' => $items, 'user_id' => $user?->id]);
        } catch (CheckoutRejected $e) {
            return back()->withInput()->with('checkout_error', $this->reason($e));
        }

        if ($created) {
            $mailer->placed($order);
        }
        $cart->clear();
        $request->session()->forget(self::KEY);
        $request->session()->put(self::LAST_ORDER, $order->number);
        if ($user) {
            $this->rememberAddress($user, $order);
        } else {
            $request->session()->put(self::GUEST_ORDERS, array_slice([$order->number, ...$request->session()->get(self::GUEST_ORDERS, [])], 0, 20));
        }

        return redirect()->route($order->awaitsPayment() ? 'pay' : 'thanks', $order->number);
    }

    /** Shown only to the browser that placed the order, or to the customer who owns it. */
    public function thanks(Request $request, string $number): Response
    {
        $order = Order::query()->with('items')->where('number', $number)->first();
        $mine = $order && self::owns($request, $order);

        return response()->view('pages.thanks', ['order' => $mine ? $order : null], $mine ? 200 : 404);
    }

    /** This browser placed the order, the signed-in customer owns it, or the link came signed in an order email. */
    public static function owns(Request $request, Order $order): bool
    {
        return $request->session()->get(self::LAST_ORDER) === $order->number
            || in_array($order->number, $request->session()->get(self::GUEST_ORDERS, []), true)
            || ($order->user_id && $order->user_id === $request->user()?->id)
            || $request->hasValidSignature();
    }

    /** A customer's first order fills their saved phone and address. */
    private function rememberAddress(User $user, Order $order): void
    {
        $user->fill(array_filter([
            'phone' => $user->phone ? null : $order->customer_phone,
            'address' => $user->address ? null : $order->address,
            'pincode' => $user->pincode ? null : $order->pincode,
        ]))->save();
    }

    /** The server's reason in the shopper's language. */
    private function reason(CheckoutRejected $e): string
    {
        $catalogue = app(Catalogue::class);
        $item = fn (array $i) => ($catalogue->product($i['id'])?->name() ?? $i['id']).' ('.__('dn.w.'.$i['w']).')';

        return match ($e->reason) {
            'min_order' => __('dn.cart.minmsg', ['min' => $e->details['min'], 'rem' => max(0, $e->details['min'] - $e->details['subtotal'])]),
            'pincode' => __('dn.pin.bad'),
            'unavailable' => __('dn.co.err.gone', ['items' => implode(', ', array_map($item, $e->details['items']))]),
            'stock' => implode(' ', array_map(fn ($i) => __($i['max'] ? 'dn.co.err.stock' : 'dn.co.err.soldout', ['item' => $item($i), 'n' => $i['max']]), $e->details['items'])),
            default => __('dn.co.err.form'),
        };
    }
}
