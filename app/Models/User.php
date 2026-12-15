<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

/** A storefront customer (admins are App\Models\Admin). */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'pincode',
    ];

    /** @var list<string> */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'cart' => 'array',
            'wishlist' => 'array',
            'blocked_at' => 'datetime',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isBlocked(): bool
    {
        return $this->blocked_at !== null;
    }

    /** Removes personal details and signs the customer out everywhere; orders keep their own copy of name and address. */
    public function anonymise(): void
    {
        $this->forceFill([
            'name' => 'Deleted customer',
            'email' => 'deleted-'.$this->id.'@deleted.invalid',
            'phone' => null, 'address' => null, 'pincode' => null, 'cart' => null, 'wishlist' => null,
            'password' => Str::random(40), 'remember_token' => null, 'blocked_at' => now(),
        ])->save();
        $this->delete();
    }
}
