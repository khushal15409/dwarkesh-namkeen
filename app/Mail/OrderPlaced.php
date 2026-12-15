<?php

namespace App\Mail;

use App\Models\Order;
use App\Services\StoreSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class OrderPlaced extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('dn.mail.placed.subject', ['n' => $this->order->number, 'brand' => $this->brand()]));
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.orders.placed', with: [
            'order' => $this->order->loadMissing('items'),
            'brand' => $this->brand(),
            // Signed, so the link opens the order without the browser that placed it.
            'link' => URL::signedRoute('thanks', $this->order->number),
        ]);
    }

    private function brand(): string
    {
        return (string) app(StoreSettings::class)->get('brand');
    }
}
