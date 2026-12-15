{{-- Payment details of an order, with the Razorpay ids and a full refund for paid online orders. --}}
@php($tz = config('admin.timezone'))
<section aria-labelledby="payment-title" class="card p-4 sm:p-6">
    <div class="flex items-center justify-between gap-3">
        <h2 id="payment-title" class="text-[0.9375rem] font-bold">Payment</h2>
        @include('admin.orders.payment')
    </div>
    <dl class="mt-4 grid gap-3 text-sm">
        <div class="flex justify-between gap-4"><dt class="text-ink-soft">Method</dt><dd class="text-right font-semibold text-ink">{{ $order->paymentLabel() }}</dd></div>
        @if ($order->isOnline())
            @foreach (['Razorpay order' => $order->razorpay_order_id, 'Payment id' => $order->razorpay_payment_id, 'Refund id' => $order->razorpay_refund_id] as $label => $id)
                @if ($id)
                    <div class="flex justify-between gap-4"><dt class="shrink-0 text-ink-soft">{{ $label }}</dt><dd class="min-w-0 break-all text-right font-mono text-xs text-ink">{{ $id }}</dd></div>
                @endif
            @endforeach
            @if ($order->paid_at)
                <div class="flex justify-between gap-4"><dt class="text-ink-soft">Paid</dt><dd class="text-right text-ink">{{ $order->paid_at->timezone($tz)->format('j M Y, g:i a') }}</dd></div>
            @endif
            @if ($order->refunded_at)
                <div class="flex justify-between gap-4"><dt class="text-ink-soft">Refunded</dt><dd class="text-right text-ink">{{ $order->refunded_at->timezone($tz)->format('j M Y, g:i a') }}</dd></div>
            @endif
        @endif
    </dl>

    @if ($order->awaitsPayment())
        <p class="mt-4 flex items-start gap-2 rounded-field bg-saffron/10 p-3 text-sm font-semibold text-saffron-deep">
            <x-admin.icon name="alert" :size="18" class="shrink-0" /> Not paid yet. Do not pack this order until the payment arrives.
        </p>
    @endif

    @if ($order->isOnline() && $order->isPaid())
        <form method="POST" action="{{ route('admin.orders.refund', $order) }}" class="mt-4 border-t border-line/70 pt-4"
            data-confirm="₹{{ number_format($order->total) }} will be refunded in full to the customer through Razorpay. This cannot be undone."
            data-confirm-label="Refund ₹{{ number_format($order->total) }}">
            @csrf
            <button type="submit" class="btn w-full text-chili hover:bg-chili/10">
                <x-admin.icon name="back" :size="17" /> Refund ₹{{ number_format($order->total) }}
            </button>
        </form>
    @endif
</section>
