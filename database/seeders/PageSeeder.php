<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Loads the About and policy texts (exported from the original public/js/i18n-content.js).
 * Safe to re-run: pages are matched by slug and only created when missing, so edits are kept.
 */
class PageSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/pages.json')), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($data) {
            foreach ($data as $slug => $page) {
                Page::query()->firstOrCreate(['slug' => $slug], [
                    'title_gu' => $page['title'][0], 'title_en' => $page['title'][1], 'title_hi' => $page['title'][2],
                    'content_gu' => $page['content']['gu'], 'content_en' => $page['content']['en'], 'content_hi' => $page['content']['hi'],
                ]);
            }
        });
    }
}
