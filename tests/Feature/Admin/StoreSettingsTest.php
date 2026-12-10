<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Services\StoreSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): Admin
    {
        return Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']);
    }

    private function validInput(array $overrides = []): array
    {
        return array_replace([
            'brand' => 'Dwarkesh Namkeen',
            'phone' => '+91 98765 43210',
            'whatsapp' => '+91 98765-43210',
            'email' => 'hello@dwarkesh.test',
            'address' => 'Varachha, Surat',
            'social' => ['facebook' => 'https://facebook.com/dwarkesh', 'instagram' => '', 'youtube' => '', 'twitter' => ''],
            'min_order' => '600',
            'delivery_charge' => '40',
            'service_city' => 'Surat',
            'service_pincodes' => "395001, 395002\n395007 395007",
            'area_charges' => [['pincode' => '395007', 'charge' => '70'], ['pincode' => '', 'charge' => '']],
            'demo_prices' => '0',
        ], $overrides);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin/settings')->assertRedirect('/admin/login');
        $this->put('/admin/settings', $this->validInput())->assertRedirect('/admin/login');
    }

    public function test_admin_can_log_in_and_wrong_password_is_rejected(): void
    {
        $this->admin();

        $this->post('/admin/login', ['email' => 'owner@dwarkesh.test', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest('admin');

        $this->post('/admin/login', ['email' => 'OWNER@dwarkesh.test', 'password' => 'secret-pass-123'])->assertRedirect('/admin');
        $this->assertAuthenticated('admin');
    }

    public function test_settings_page_shows_defaults(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->get('/admin/settings')
            ->assertOk()
            ->assertSee('Store settings')
            ->assertSee('395010');
    }

    public function test_saving_normalises_values_and_feeds_the_storefront(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->put('/admin/settings', $this->validInput())
            ->assertRedirect('/admin/settings')
            ->assertSessionHasNoErrors();

        $store = app(StoreSettings::class);
        $this->assertSame('919876543210', $store->get('whatsapp'));
        $this->assertSame(['395001', '395002', '395007'], $store->get('service_pincodes'));
        $this->assertTrue($store->isServiceable('395002'));
        $this->assertSame(70, $store->deliveryChargeFor('395007'));
        $this->assertSame(600, $store->get('min_order'));
        $this->assertFalse($store->get('demo_prices'));

        $this->withSession(['locale' => 'en'])->get('/contact')->assertOk()
            ->assertSee('https://wa.me/919876543210', false)
            ->assertSee('₹600 minimum order');
    }

    public function test_invalid_values_are_rejected_and_nothing_is_saved(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->put('/admin/settings', $this->validInput([
                'whatsapp' => '123',
                'social' => ['facebook' => 'not a url'],
                'min_order' => '-5',
                'service_pincodes' => '39500, 395001',
                'area_charges' => [['pincode' => '400001', 'charge' => '30']],
            ]))
            ->assertSessionHasErrors(['whatsapp', 'social.facebook', 'min_order', 'pincodes.0', 'area_charges.0.pincode']);

        $this->assertSame(500, app(StoreSettings::class)->all()['min_order']);
    }

    public function test_empty_pincode_list_is_rejected(): void
    {
        $this->actingAs($this->admin(), 'admin')
            ->put('/admin/settings', $this->validInput(['service_pincodes' => ' , ', 'area_charges' => []]))
            ->assertSessionHasErrors('pincodes');
    }
}
