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

class NewOrderAlert extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New order '.$this->order->number.' · ₹'.number_format($this->order->total).($this->order->isOnline() ? ' · online' : ' · cash on delivery'));
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.orders.alert', with: [
            'order' => $this->order->loadMissing('items'),
            'brand' => $this->brand(),
            'link' => route('admin.orders.show', $this->order),
        ]);
    }

    private function brand(): string
    {
        return (string) app(StoreSettings::class)->get('brand');
    }
}
