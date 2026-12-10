<?php

namespace Database\Seeders;

use App\Models\HomeSectionItem;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Starter home page picks, copied from DN.sections in public/js/data.js. Skips sections already set. */
class HomeSectionSeeder extends Seeder
{
    private const PICKS = [
        'best' => ['surti-sev', 'bhavnagari-gathiya', 'lasan-sev', 'masala-sev', 'mix-chevdo', 'pauva-chevdo', 'bhakarwadi', 'masala-chakri', 'methi-khakhra', 'special-farsan'],
        'featured' => ['bhavnagari-gathiya', 'mix-chevdo', 'bhakarwadi', 'masala-chakri', 'kaju-katli', 'mix-dryfruits', 'festival-gift-box', 'family-combo', 'masala-sev'],
        'popular' => ['surti-sev', 'masala-sev', 'pauva-chevdo', 'methi-khakhra', 'special-farsan', 'banana-wafers', 'mix-namkeen', 'mohanthal', 'bhavnagari-gathiya'],
        'fresh' => ['navratna-mix', 'mix-namkeen', 'potato-wafers', 'roasted-almonds', 'farsi-puri', 'udad-papad', 'lasan-sev', 'family-combo', 'festival-gift-box'],
    ];

    public function run(): void
    {
        $ids = Product::query()->pluck('id', 'slug');

        DB::transaction(function () use ($ids) {
            foreach (self::PICKS as $section => $slugs) {
                if (HomeSectionItem::query()->where('section', $section)->exists()) {
                    continue;
                }
                foreach (array_values(array_filter($slugs, fn ($s) => isset($ids[$s]))) as $i => $slug) {
                    HomeSectionItem::query()->create(['section' => $section, 'product_id' => $ids[$slug], 'position' => $i]);
                }
            }
        });
    }
}
