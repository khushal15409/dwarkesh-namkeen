<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One store setting per row: `key` => JSON `value`. Read through App\Services\StoreSettings. */
class Setting extends Model
{
    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }
}
