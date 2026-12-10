<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CleanUrlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $sev = Category::query()->create(['slug' => 'sev', 'name_gu' => 'સેવ', 'name_en' => 'Sev', 'sort_order' => 1]);
        Product::query()->create([
            'category_id' => $sev->id, 'slug' => 'surti-sev', 'name_gu' => 'સુરતી સેવ', 'name_en' => 'Surti Sev',
            'price_per_kg' => 400, 'mrp_per_kg' => 400, 'weights' => [250], 'stock' => [250 => 5],
        ]);
    }

    public function test_the_main_pages_answer_on_clean_paths(): void
    {
        foreach (['/', '/shop', '/shop/sev', '/product/surti-sev', '/blog', '/about', '/contact', '/cart', '/checkout', '/account',
            '/forgot-password', '/privacy-policy', '/terms-conditions', '/shipping-policy', '/refund-policy'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            // A missing translation would print its raw key, such as dn.sec.featured.
            $this->assertDoesNotMatchRegularExpression('/\bdn\.[a-z]+\.[A-Za-z0-9]/', $html, "Untranslated key on $path");
        }
    }

    public function test_links_on_the_page_use_clean_paths(): void
    {
        $html = $this->get('/shop')->assertOk()->getContent();

        $this->assertStringContainsString('href="'.url('/product/surti-sev').'"', $html);
        $this->assertStringContainsString('href="'.url('/shop/sev').'"', $html);
        $this->assertDoesNotMatchRegularExpression('/href="[^"]*\.html/', $html);
    }

    public function test_unknown_paths_show_the_404_page(): void
    {
        foreach (['/shop/no-such-category', '/product/nope', '/blog/nope', '/nothing-here', '/nothing.html'] as $path) {
            $this->get($path)->assertNotFound();
        }
    }

    public function test_the_header_search_category_moves_into_the_path(): void
    {
        $this->get('/shop?cat=sev&q=surti')->assertRedirect('/shop/sev?q=surti');
    }

    public function test_old_html_addresses_redirect_permanently(): void
    {
        $moves = [
            '/index.html' => '/',
            '/shop.html' => '/shop',
            '/shop.html?cat=sev' => '/shop/sev',
            '/shop.html?cat=sev&q=surti&sort=lo&offers=1' => '/shop/sev?q=surti&sort=lo&offers=1',
            '/shop.html?q=kaju' => '/shop?q=kaju',
            '/product.html?id=surti-sev' => '/product/surti-sev',
            '/product.html' => '/shop',
            '/blog.html' => '/blog',
            '/post.html?id=fresh-sev' => '/blog/fresh-sev',
            '/about.html' => '/about',
            '/contact.html' => '/contact',
            '/cart.html' => '/cart',
            '/checkout.html' => '/checkout',
            '/account.html' => '/account',
            '/forgot-password.html' => '/forgot-password',
            '/privacy-policy.html' => '/privacy-policy',
            '/terms-conditions.html' => '/terms-conditions',
            '/shipping-policy.html' => '/shipping-policy',
            '/refund-policy.html' => '/refund-policy',
        ];
        foreach ($moves as $from => $to) {
            $this->get($from)->assertStatus(301)->assertRedirect(url($to));
        }
    }

    public function test_the_thank_you_page_is_only_for_the_orders_browser(): void
    {
        $order = Order::query()->create([
            'number' => 'DN-2001', 'idempotency_key' => 'thank-you-key-000000', 'customer_name' => 'Ravi', 'customer_phone' => '9876543210',
            'address' => 'Surat', 'pincode' => '395001', 'subtotal' => 500, 'delivery_charge' => 0, 'total' => 500,
        ]);

        $this->get('/order/DN-2001/thank-you')->assertNotFound()->assertDontSee('DN-2001');
        $this->get('/thank-you.html')->assertRedirect('/');

        $this->withSession(['last_order' => $order->number]);
        $this->get('/order/DN-2001/thank-you')->assertOk()->assertSee('DN-2001');
        $this->get('/thank-you.html')->assertRedirect('/order/DN-2001/thank-you');
    }

    public function test_model_urls_are_clean(): void
    {
        $this->assertSame(url('/product/surti-sev'), Product::query()->sole()->url());
        $this->assertSame(url('/shop/sev'), Category::query()->sole()->url());
        $this->assertSame(url('/blog/fresh-sev'), (new BlogPost(['slug' => 'fresh-sev']))->url());
    }
}
