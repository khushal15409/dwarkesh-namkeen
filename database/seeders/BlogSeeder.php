<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Loads the starter blog posts (exported from the original public/js data files).
 * Safe to re-run: rows are matched by slug and only created when missing.
 */
class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/blog.json')), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($data) {
            foreach ($data['posts'] as $p) {
                if (BlogPost::query()->where('slug', $p['slug'])->exists()) {
                    continue;
                }

                BlogPost::query()->create([
                    'slug' => $p['slug'],
                    'title_gu' => $p['title'][0], 'title_en' => $p['title'][1], 'title_hi' => $p['title'][2],
                    'excerpt_gu' => $p['excerpt'][0], 'excerpt_en' => $p['excerpt'][1], 'excerpt_hi' => $p['excerpt'][2],
                    'body_gu' => $p['body'][0], 'body_en' => $p['body'][1], 'body_hi' => $p['body'][2],
                    'tag_gu' => $p['tag'][0], 'tag_en' => $p['tag'][1], 'tag_hi' => $p['tag'][2],
                    'image' => $this->copyCover($p['slug'], $p['image']),
                    'published_on' => $p['published_on'],
                    'is_published' => true,
                ]);
            }
        });

        $this->command?->info(count($data['posts']).' blog posts ready.');
    }

    /** Copies the bundled cover onto the public disk so it can be replaced or removed like an upload. */
    private function copyCover(string $slug, string $bundled): ?string
    {
        $source = public_path($bundled);
        if (! is_file($source)) {
            return null;
        }

        $path = 'blog/'.$slug.'.'.pathinfo($source, PATHINFO_EXTENSION);
        Storage::disk('public')->put($path, file_get_contents($source));

        return $path;
    }
}
