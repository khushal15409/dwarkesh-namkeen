<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'product_id', 'product_slug', 'product_name', 'weight', 'unit_price', 'quantity', 'line_total',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'integer',
            'unit_price' => 'integer',
            'quantity' => 'integer',
            'line_total' => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function packLabel(): string
    {
        return $this->weight >= 1000 ? ($this->weight / 1000).' kg' : $this->weight.' g';
    }
}
