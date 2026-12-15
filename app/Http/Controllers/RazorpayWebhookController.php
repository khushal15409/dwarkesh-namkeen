<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Payments\PaymentService;
use App\Services\Payments\Razorpay;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

/**
 * Razorpay webhooks (Dashboard → Webhooks → URL /webhooks/razorpay with payment.captured, payment.failed,
 * refund.processed). The signature is checked on the raw body; repeats change nothing.
 */
class RazorpayWebhookController extends Controller
{
    public function __invoke(Request $request, Razorpay $razorpay, PaymentService $payments): Response
    {
        if (! $razorpay->webhookSignatureIsValid($request->getContent(), (string) $request->header('X-Razorpay-Signature'))) {
            return response('Invalid signature', 400);
        }

        $event = (string) $request->json('event');
        $payment = (array) $request->json('payload.payment.entity', []);

        match ($event) {
            'payment.captured' => $this->captured($payment, $payments),
            'payment.failed' => ($order = $this->orderFor($payment)) && $payments->markFailed($order, $payment['id'] ?? null),
            'refund.processed' => $this->refunded((array) $request->json('payload.refund.entity', []), $payments),
            default => null,
        };

        return response('OK');
    }

    private function captured(array $payment, PaymentService $payments): void
    {
        $order = $this->orderFor($payment);
        if (! $order) {
            return;
        }
        if ((int) ($payment['amount'] ?? 0) !== $order->amountInPaise()) {
            Log::warning('Razorpay payment amount does not match the order', ['order' => $order->number, 'amount' => $payment['amount'] ?? null]);

            return;
        }
        $payments->markPaid($order, (string) $payment['id']);
    }

    private function refunded(array $refund, PaymentService $payments): void
    {
        $order = Order::query()->where('razorpay_payment_id', $refund['payment_id'] ?? '')->first();
        if ($order && ($refund['id'] ?? null)) {
            $payments->markRefunded($order, $refund['id']);
        }
    }

    private function orderFor(array $payment): ?Order
    {
        return ($payment['order_id'] ?? null) ? Order::query()->where('razorpay_order_id', $payment['order_id'])->first() : null;
    }
}
