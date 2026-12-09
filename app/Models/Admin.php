<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/** Back-office staff. Kept apart from `users`, which will hold storefront customers. */
class Admin extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }
}
