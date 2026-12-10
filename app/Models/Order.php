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

    protected $fillable = [
        'user_id', 'number', 'idempotency_key', 'status',
        'customer_name', 'customer_phone', 'customer_email', 'address', 'pincode', 'notes',
        'payment_method', 'subtotal', 'delivery_charge', 'total',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'delivery_charge' => 'integer',
            'total' => 'integer',
            'restocked_at' => 'datetime',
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

    public function scopeNew(Builder $query): Builder
    {
        return $query->where('status', 'new');
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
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
