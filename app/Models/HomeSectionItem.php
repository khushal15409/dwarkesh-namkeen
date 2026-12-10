<?php

namespace App\Models;

use App\Models\Concerns\RefreshesCatalogue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeSectionItem extends Model
{
    use RefreshesCatalogue;

    /** Section key (as used in DN.sections) => admin label. */
    public const SECTIONS = [
        'best' => 'Best sellers',
        'featured' => 'Featured',
        'popular' => 'Popular',
        'fresh' => 'Fresh arrivals',
    ];

    public const MAX_PER_SECTION = 12;

    protected $fillable = ['section', 'product_id', 'position'];

    protected function casts(): array
    {
        return ['position' => 'integer'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
