<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Services\OrderMailer;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Online payment state of an order. Stock is taken once when the order is placed, so nothing here
 * touches stock; every change is guarded by the current payment status, so repeats are harmless.
 */
class PaymentService
{
    public function __construct(private Razorpay $razorpay, private OrderMailer $mailer) {}

    /** The Razorpay order for this order, created once for the server-computed total. */
    public function gatewayOrderId(Order $order): string
    {
        if ($order->razorpay_order_id) {
            return $order->razorpay_order_id;
        }

        $created = $this->razorpay->createOrder($order->amountInPaise(), $order->number, ['order' => $order->number]);
        if (($created['amount'] ?? null) !== $order->amountInPaise() || empty($created['id'])) {
            throw new RuntimeException('Razorpay returned an unexpected order.');
        }

        // Two tabs may race here; the first id saved wins and is used by both.
        Order::query()->whereKey($order->id)->whereNull('razorpay_order_id')->update(['razorpay_order_id' => $created['id']]);

        return $order->refresh()->razorpay_order_id;
    }

    /** Checkout's success callback: only a valid signature for this order's Razorpay order marks it paid. */
    public function confirmFromCheckout(Order $order, string $gatewayOrderId, string $paymentId, string $signature): bool
    {
        if (! $order->razorpay_order_id || ! hash_equals($order->razorpay_order_id, $gatewayOrderId)
            || ! $this->razorpay->paymentSignatureIsValid($gatewayOrderId, $paymentId, $signature)) {
            return false;
        }
        $this->markPaid($order, $paymentId);

        return true;
    }

    /** @return bool whether this call changed the order (false when it was already paid) */
    public function markPaid(Order $order, string $paymentId): bool
    {
        $changed = DB::transaction(function () use ($order, $paymentId) {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);
            if (! in_array($order->payment_status, ['pending', 'failed'], true)) {
                return false;
            }
            $order->forceFill(['payment_status' => 'paid', 'razorpay_payment_id' => $paymentId, 'paid_at' => now()])->save();

            return true;
        });

        if ($changed) {
            $this->mailer->paid($order->refresh());
        }

        return $changed;
    }

    public function markFailed(Order $order, ?string $paymentId): bool
    {
        return Order::query()->whereKey($order->id)->where('payment_status', 'pending')
            ->update(['payment_status' => 'failed', 'razorpay_payment_id' => $paymentId]) === 1;
    }

    public function markRefunded(Order $order, string $refundId): bool
    {
        return Order::query()->whereKey($order->id)->where('payment_status', 'paid')
            ->update(['payment_status' => 'refunded', 'razorpay_refund_id' => $refundId, 'refunded_at' => now()]) === 1;
    }

    /** Full refund through Razorpay for a paid online order. */
    public function refund(Order $order): void
    {
        if (! $order->isOnline() || ! $order->isPaid() || ! $order->razorpay_payment_id) {
            throw new RuntimeException('Only paid online orders can be refunded.');
        }

        $refund = $this->razorpay->refund($order->razorpay_payment_id, $order->amountInPaise());
        $this->markRefunded($order, (string) $refund['id']);
    }
}
