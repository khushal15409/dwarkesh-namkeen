<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Payments\PaymentService;
use App\Services\Payments\Razorpay;
use App\Services\StoreSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Throwable;

/** Paying an online order with Razorpay Checkout; also the retry page for a failed or abandoned payment. */
class PaymentController extends Controller
{
    public function show(Request $request, string $number, PaymentService $payments, Razorpay $razorpay, StoreSettings $settings): Response|RedirectResponse
    {
        $order = $this->ownedOrder($request, $number);
        if (! $order->awaitsPayment()) {
            return redirect()->route('thanks', $order->number);
        }

        $checkout = null;
        if (Razorpay::configured()) {
            try {
                $checkout = [
                    'key' => $razorpay->keyId(),
                    'order_id' => $payments->gatewayOrderId($order),
                    'amount' => $order->amountInPaise(),
                    'currency' => 'INR',
                    'name' => $settings->get('brand'),
                    'description' => __('dn.ty.id').' '.$order->number,
                    'image' => $settings->imageUrl('logo', 'images/logo.png'),
                    'prefill' => ['name' => $order->customer_name, 'contact' => '+91'.$order->customer_phone, 'email' => (string) $order->customer_email],
                    'theme' => ['color' => '#364127'],
                ];
            } catch (Throwable $e) {
                Log::error('Razorpay order could not be created', ['order' => $order->number, 'error' => $e->getMessage()]);
            }
        }

        return response()->view('pages.pay', ['order' => $order, 'checkout' => $checkout]);
    }

    /** Checkout's success handler posts here; the signature is checked before anything changes. */
    public function verify(Request $request, string $number, PaymentService $payments): RedirectResponse
    {
        $order = $this->ownedOrder($request, $number);
        $data = $request->validate([
            'razorpay_order_id' => ['required', 'string', 'max:40'],
            'razorpay_payment_id' => ['required', 'string', 'max:40'],
            'razorpay_signature' => ['required', 'string', 'max:128'],
        ]);

        if ($order->isPaid()) {
            return redirect()->route('thanks', $order->number);
        }
        if (! $payments->confirmFromCheckout($order, $data['razorpay_order_id'], $data['razorpay_payment_id'], $data['razorpay_signature'])) {
            Log::warning('Razorpay signature mismatch', ['order' => $order->number]);

            return redirect()->route('pay', $order->number)->with('pay_error', __('dn.pay.err.verify'));
        }

        return redirect()->route('thanks', $order->number)->with('toast', __('dn.pay.done'));
    }

    private function ownedOrder(Request $request, string $number): Order
    {
        $order = Order::query()->with('items')->where('number', $number)->first();
        abort_unless($order && $order->isOnline() && CheckoutController::owns($request, $order), 404);

        // A signed email link stands in for the session from here on.
        if ($request->hasValidSignature()) {
            $request->session()->put(CheckoutController::GUEST_ORDERS, array_unique([$order->number, ...$request->session()->get(CheckoutController::GUEST_ORDERS, [])]));
        }

        return $order;
    }
}
