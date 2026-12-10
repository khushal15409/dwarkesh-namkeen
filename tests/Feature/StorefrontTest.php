<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $sev = Category::query()->create(['slug' => 'sev', 'name_gu' => 'સેવ', 'name_en' => 'Sev', 'name_hi' => 'सेव', 'sort_order' => 1]);
        $sweet = Category::query()->create(['slug' => 'sweets', 'name_gu' => 'મીઠાઈ', 'name_en' => 'Sweets', 'sort_order' => 2]);
        Product::query()->create([
            'category_id' => $sev->id, 'slug' => 'surti-sev', 'name_gu' => 'સુરતી સેવ', 'name_en' => 'Surti Sev', 'name_hi' => 'सूरती सेव',
            'price_per_kg' => 400, 'mrp_per_kg' => 440, 'weights' => [250, 500], 'stock' => [250 => 10, 500 => 3], 'is_offer' => true,
        ]);
        Product::query()->create([
            'category_id' => $sweet->id, 'slug' => 'kaju-katri', 'name_gu' => 'કાજુ કતરી', 'name_en' => 'Kaju Katri',
            'price_per_kg' => 1200, 'mrp_per_kg' => 1200, 'weights' => [250], 'stock' => [250 => 4],
        ]);
    }

    private function en()
    {
        return $this->withSession(['locale' => 'en']);
    }

    public function test_the_home_page_renders_server_side_in_gujarati_by_default(): void
    {
        $this->get('/')->assertOk()->assertSee('<html lang="gu"', false)->assertSee('સુરતી સેવ');
    }

    public function test_the_language_switch_sets_session_cookie_and_html_lang(): void
    {
        $this->from('/shop')->get('/lang/hi')->assertRedirect('/shop')
            ->assertSessionHas('locale', 'hi')->assertCookie('dn_lang', 'hi');
        $this->get('/shop')->assertSee('<html lang="hi"', false)->assertSee('सूरती सेव');

        $this->get('/lang/fr')->assertNotFound();
    }

    public function test_the_shop_filters_by_category_search_and_offers(): void
    {
        $this->en()->get('/shop/sev')->assertOk()->assertSee('Surti Sev')->assertDontSee('Kaju Katri');
        $this->en()->get('/shop?q=kaju')->assertSee('Kaju Katri')->assertDontSee('Surti Sev');
        $this->en()->get('/shop?offers=1')->assertSee('Surti Sev')->assertDontSee('Kaju Katri');
        $this->en()->get('/shop?sort=price-high&q=<script>')->assertOk()->assertSee('&lt;script&gt;', false)->assertDontSee('"<script>', false);
    }

    public function test_the_product_page_and_a_missing_product(): void
    {
        $this->en()->get('/product/surti-sev')->assertOk()->assertSee('Surti Sev')->assertSee('₹100');
        $this->en()->get('/product/nope')->assertNotFound();
    }

    public function test_adding_to_the_cart_is_capped_by_stock(): void
    {
        $this->en()->from('/shop')->post('/cart', ['id' => 'surti-sev', 'w' => 500, 'q' => 2])
            ->assertRedirect('/shop')->assertSessionHas('cart', ['surti-sev|500' => 2]);

        $this->postJson('/cart', ['id' => 'surti-sev', 'w' => 500, 'q' => 5])
            ->assertOk()->assertJson(['ok' => false, 'cartCount' => 3])->assertJsonStructure(['message', 'drawer', 'wishCount']);
        $this->assertSame(['surti-sev|500' => 3], session('cart'));
    }

    public function test_unknown_products_and_weights_are_refused(): void
    {
        $this->postJson('/cart', ['id' => 'nope', 'w' => 500, 'q' => 1])->assertUnprocessable();
        $this->postJson('/cart', ['id' => 'kaju-katri', 'w' => 500, 'q' => 1])->assertUnprocessable();
        $this->assertNull(session('cart'));
    }

    public function test_cart_lines_update_remove_and_clear(): void
    {
        $this->withSession(['cart' => ['surti-sev|250' => 1, 'kaju-katri|250' => 1]]);

        $this->patch('/cart', ['id' => 'surti-sev', 'w' => 250, 'q' => 4]);
        $this->assertSame(4, session('cart')['surti-sev|250']);

        $this->patch('/cart', ['id' => 'kaju-katri', 'w' => 250, 'q' => 0]);
        $this->assertArrayNotHasKey('kaju-katri|250', session('cart'));
        $this->en()->get('/cart')->assertOk()->assertSee('Surti Sev')->assertSee('₹400');

        $this->delete('/cart');
        $this->assertEmpty(session('cart'));
    }

    public function test_the_wishlist_toggles(): void
    {
        $this->postJson('/wishlist', ['id' => 'surti-sev'])->assertOk()->assertJson(['wished' => true, 'wishCount' => 1]);
        $this->postJson('/wishlist', ['id' => 'surti-sev'])->assertOk()->assertJson(['wished' => false, 'wishCount' => 0]);
    }

    public function test_content_pages_render(): void
    {
        foreach (['/about', '/contact', '/blog', '/cart', '/checkout', '/account', '/privacy-policy'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/nothing-here.html')->assertNotFound();
    }
}
