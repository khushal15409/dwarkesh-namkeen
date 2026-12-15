<?php

namespace App\Services;

use App\Mail\NewOrderAlert;
use App\Mail\OrderPlaced;
use App\Mail\PaymentReceived;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

/** Queued order emails: the customer's in the language they shopped in, the shop's in English. */
class OrderMailer
{
    public function __construct(private StoreSettings $settings) {}

    public function placed(Order $order): void
    {
        if ($order->customer_email) {
            Mail::to($order->customer_email, $order->customer_name)->locale($order->locale)->queue(new OrderPlaced($order));
        }
        if ($shop = $this->settings->get('email')) {
            Mail::to($shop)->locale('en')->queue(new NewOrderAlert($order));
        }
    }

    public function paid(Order $order): void
    {
        if ($order->customer_email) {
            Mail::to($order->customer_email, $order->customer_name)->locale($order->locale)->queue(new PaymentReceived($order));
        }
    }
}
