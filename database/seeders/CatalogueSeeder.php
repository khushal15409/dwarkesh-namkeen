<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Loads the starter catalogue (exported from the original public/js data files).
 * Safe to re-run: rows are matched by slug and only created when missing.
 */
class CatalogueSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/catalogue.json')), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($data) {
            $categoryIds = [];
            foreach ($data['categories'] as $c) {
                $categoryIds[$c['slug']] = Category::query()->firstOrCreate(['slug' => $c['slug']], [
                    'name_gu' => $c['name'][0], 'name_en' => $c['name'][1], 'name_hi' => $c['name'][2],
                    'description_gu' => $c['description'][0], 'description_en' => $c['description'][1], 'description_hi' => $c['description'][2],
                    'ingredients_gu' => $c['ingredients'][0], 'ingredients_en' => $c['ingredients'][1], 'ingredients_hi' => $c['ingredients'][2],
                    'sort_order' => $c['sort_order'],
                ])->id;
            }

            foreach ($data['products'] as $p) {
                Product::query()->firstOrCreate(['slug' => $p['slug']], [
                    'category_id' => $categoryIds[$p['category']],
                    'name_gu' => $p['name'][0], 'name_en' => $p['name'][1], 'name_hi' => $p['name'][2],
                    'price_per_kg' => $p['price_per_kg'],
                    'mrp_per_kg' => $p['mrp_per_kg'],
                    'weights' => $p['weights'],
                    'stock' => $p['stock'],
                    'is_offer' => $p['is_offer'],
                    'sort_order' => $p['sort_order'],
                ]);
            }
        });

        $this->command?->info(count($data['categories']).' categories, '.count($data['products']).' products ready.');
    }
}
