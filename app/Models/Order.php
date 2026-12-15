<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** status => admin label, in the order an order moves through them. */
    public const STATUSES = [
        'new' => 'New',
        'confirmed' => 'Confirmed',
        'packed' => 'Packed',
        'out_for_delivery' => 'Out for delivery',
        'delivered' => 'Delivered',
        'cancelled' => 'Cancelled',
    ];

    public const PAYMENT_METHODS = ['cod' => 'Cash on delivery', 'online' => 'Online (Razorpay)'];

    public const PAYMENT_STATUSES = ['pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed', 'refunded' => 'Refunded'];

    protected $fillable = [
        'user_id', 'number', 'idempotency_key', 'status',
        'customer_name', 'customer_phone', 'customer_email', 'address', 'pincode', 'notes',
        'payment_method', 'payment_status', 'locale', 'subtotal', 'delivery_charge', 'total',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'delivery_charge' => 'integer',
            'total' => 'integer',
            'restocked_at' => 'datetime',
            'paid_at' => 'datetime',
            'refunded_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** New orders the shop should act on: online orders count only once paid. */
    public function scopeNew(Builder $query): Builder
    {
        return $query->where('status', 'new')
            ->where(fn (Builder $q) => $q->where('payment_method', 'cod')->orWhere('payment_status', 'paid'));
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isOnline(): bool
    {
        return $this->payment_method === 'online';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    /** An online order the shopper can still pay for (a failed or abandoned attempt can be retried). */
    public function awaitsPayment(): bool
    {
        return $this->isOnline() && in_array($this->payment_status, ['pending', 'failed'], true) && ! $this->isCancelled();
    }

    /** The total in paise, as Razorpay expects. */
    public function amountInPaise(): int
    {
        return $this->total * 100;
    }

    public function paymentLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** WhatsApp chat with the customer (Indian mobile numbers), with a short greeting filled in. */
    public function whatsappUrl(): string
    {
        $text = "Hello {$this->customer_name}, this is Dwarkesh Namkeen about your order {$this->number}.";

        return 'https://wa.me/91'.$this->customer_phone.'?text='.rawurlencode($text);
    }
}
