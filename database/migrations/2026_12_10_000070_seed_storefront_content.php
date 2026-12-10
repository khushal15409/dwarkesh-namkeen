<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Moves the hero slides, promo cards and FAQs that used to be fixed wording into their tables, so the admin can edit them. */
    public function up(): void
    {
        $lang = ['gu' => require lang_path('gu/dn.php'), 'en' => require lang_path('en/dn.php'), 'hi' => require lang_path('hi/dn.php')];
        $pick = fn (string $column, callable $key) => collect($lang)->mapWithKeys(fn ($lines, $code) => ["{$column}_$code" => $key($lines)])->all();
        $now = now();

        if (! DB::table('banners')->exists()) {
            $hero = [[1, 'images/banners/01.jpg', 'cream', '/shop'], [2, 'images/banners/03.jpg', 'red', '/shop/giftpack'], [3, 'images/banners/02.jpg', 'gold', '/shop']];
            foreach ($hero as $i => [$n, $image, $tone, $link]) {
                DB::table('banners')->insert(['placement' => 'hero', 'image' => $image, 'tone' => $tone, 'link' => $link, 'sort_order' => $i + 1,
                    'is_active' => true, 'created_at' => $now, 'updated_at' => $now]
                    + $pick('title', fn ($l) => $l["hero.$n.title"] ?? null)
                    + $pick('text', fn ($l) => $l["hero.$n.sub"] ?? null)
                    + $pick('cta', fn ($l) => $l["hero.$n.cta"] ?? null));
            }

            $promo = [[1, 'images/promo-1.jpg', 'green', '/shop'], [2, 'images/promo-2.jpg', 'green', '/shop/giftpack'], [3, 'images/promo-3.jpg', 'red', '/shop?offers=1']];
            foreach ($promo as $i => [$n, $image, $tone, $link]) {
                DB::table('banners')->insert(['placement' => 'promo', 'image' => $image, 'tone' => $tone, 'link' => $link, 'sort_order' => $i + 1,
                    'is_active' => true, 'created_at' => $now, 'updated_at' => $now]
                    + $pick('eyebrow', fn ($l) => $l["promo.{$n}e"] ?? null)
                    + $pick('title', fn ($l) => $l["promo.$n"] ?? null)
                    + $pick('text', fn ($l) => $l["promo.{$n}d"] ?? null)
                    + $pick('points', fn ($l) => $n === 1 ? implode("\n", [$l['promo.p1'], $l['promo.p2'], $l['promo.p3']]) : null)
                    + $pick('cta', fn ($l) => $l['shop.now'] ?? null));
            }
        }

        if (! DB::table('faqs')->exists()) {
            foreach (range(1, 5) as $n) {
                DB::table('faqs')->insert(['sort_order' => $n, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now]
                    + $pick('question', fn ($l) => $l["faq.q$n"] ?? null)
                    + $pick('answer', fn ($l) => $l["faq.a$n"] ?? null));
            }
        }
    }

    public function down(): void
    {
        DB::table('banners')->delete();
        DB::table('faqs')->delete();
    }
};
