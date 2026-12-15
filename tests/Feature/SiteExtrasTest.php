<?php

namespace Tests\Feature;

use App\Mail\NewOrderAlert;
use App\Mail\OrderPlaced;
use App\Models\Admin;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Services\Catalogue;
use App\Services\StoreSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteExtrasTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): Admin
    {
        return Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']);
    }

    private function catalogue(): Product
    {
        $category = Category::query()->create(['slug' => 'namak-pare', 'name_gu' => 'નમક પારા', 'name_en' => 'Namak Pare', 'sort_order' => 20]);
        Catalogue::flush();

        return Product::query()->create([
            'category_id' => $category->id, 'slug' => 'surti-sev', 'name_gu' => 'સુરતી સેવ', 'name_en' => 'Surti Sev',
            'price_per_kg' => 400, 'mrp_per_kg' => 440, 'weights' => [500], 'stock' => [500 => 5],
        ]);
    }

    public function test_contact_messages_are_saved_and_managed_in_the_inbox(): void
    {
        Mail::fake();
        $this->post('/contact', ['name' => 'Asha', 'email' => 'asha@example.com', 'msg' => 'Do you deliver on Sunday?'])->assertSessionHas('contact_sent');
        $message = ContactMessage::query()->sole();
        $this->assertNull($message->read_at);

        $admin = $this->admin();
        $this->actingAs($admin, 'admin')->get('/admin/messages')->assertOk()->assertSee('Do you deliver on Sunday?');
        $this->actingAs($admin, 'admin')->get('/admin/messages?show=unread')->assertOk()->assertSee('Asha');

        $this->actingAs($admin, 'admin')->get("/admin/messages/{$message->id}")->assertOk();
        $this->assertNotNull($message->fresh()->read_at);
        $this->actingAs($admin, 'admin')->get('/admin/messages?show=unread')->assertDontSee('Do you deliver on Sunday?');

        $this->actingAs($admin, 'admin')->patch("/admin/messages/{$message->id}", ['read' => 0]);
        $this->assertNull($message->fresh()->read_at);

        $this->actingAs($admin, 'admin')->delete("/admin/messages/{$message->id}")->assertRedirect('/admin/messages');
        $this->assertSame(0, ContactMessage::query()->count());
    }

    public function test_order_emails_are_queued_in_the_shoppers_language(): void
    {
        Mail::fake();
        $this->catalogue();
        app(StoreSettings::class)->save(['min_order' => 0, 'service_pincodes' => ['395001'], 'email' => 'shop@dwarkesh.test']);

        $this->withSession(['cart' => ['surti-sev|500' => 2], 'locale' => 'gu'])->post('/orders', [
            'key' => 'test-key-000000000001', 'name' => 'Ravi', 'phone' => '9876543210', 'email' => 'ravi@example.com',
            'address' => '12 Ghod Dod Road', 'pincode' => '395001',
        ])->assertRedirectContains('/thank-you');

        Mail::assertQueued(OrderPlaced::class, fn (OrderPlaced $m) => $m->hasTo('ravi@example.com') && $m->locale === 'gu');
        Mail::assertQueued(NewOrderAlert::class, fn (NewOrderAlert $m) => $m->hasTo('shop@dwarkesh.test'));
        $this->assertStringContainsString('ઓર્ડર', (new OrderPlaced(\App\Models\Order::query()->sole()))->locale('gu')->render());
    }

    public function test_the_mobile_menu_lists_every_active_category(): void
    {
        $this->catalogue();

        $this->withSession(['locale' => 'en'])->get('/')->assertOk()->assertSee('Namak Pare');
    }

    public function test_branding_and_seo_settings_reach_the_storefront(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin, 'admin')->put('/admin/settings', [
            'brand' => 'Dwarkesh Farsan', 'min_order' => 500, 'delivery_charge' => 50, 'service_city' => 'Navsari', 'service_pincodes' => '396445',
            'logo' => UploadedFile::fake()->image('logo.png', 300, 200),
            'seo' => ['gu' => ['description' => 'ગુજરાતી વર્ણન', 'keywords' => 'સેવ'], 'en' => ['description' => 'Fresh farsan from Navsari', 'keywords' => 'farsan'], 'hi' => ['description' => '', 'keywords' => '']],
        ])->assertSessionHasNoErrors();

        $logo = app(StoreSettings::class)->get('logo');
        Storage::disk('public')->assertExists($logo);

        $this->withSession(['locale' => 'en'])->get('/')->assertOk()
            ->assertSee('storage/'.$logo, false)
            ->assertSee('content="Fresh farsan from Navsari"', false)
            ->assertSee('Dwarkesh Farsan')
            ->assertSee('Navsari');
    }

    public function test_sitemap_and_robots(): void
    {
        $product = $this->catalogue();

        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee($product->url(), false)->assertSee(route('policy', 'privacy-policy'), false);
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.route('sitemap'))->assertSee('Disallow: /admin');
    }
}
