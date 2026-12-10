<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Services\StoreSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private Product $sev;

    protected function setUp(): void
    {
        parent::setUp();
        $category = Category::query()->create(['slug' => 'sev', 'name_gu' => 'સેવ', 'name_en' => 'Sev', 'sort_order' => 1]);
        $this->sev = Product::query()->create([
            'category_id' => $category->id, 'slug' => 'surti-sev', 'name_gu' => 'સુરતી સેવ', 'name_en' => 'Surti Sev',
            'price_per_kg' => 400, 'mrp_per_kg' => 440, 'weights' => [250, 500, 1000], 'stock' => [250 => 10, 500 => 5, 1000 => 2],
        ]);
        app(StoreSettings::class)->save([
            'min_order' => 500, 'delivery_charge' => 50,
            'service_pincodes' => ['395001', '395007'],
            'area_charges' => [['pincode' => '395007', 'charge' => 30]],
        ]);
    }

    /** Details as the checkout form posts them; the basket comes from the session. */
    private function details(array $overrides = []): array
    {
        return array_replace([
            'key' => 'test-key-000000000001',
            'name' => 'Ravi Patel',
            'phone' => '9876543210',
            'email' => '',
            'address' => '12 Ghod Dod Road, Surat',
            'pincode' => '395001',
            'notes' => 'Ring twice',
        ], $overrides);
    }

    /** Places an order with the given basket ("slug|grams" => packs). */
    private function placeOrder(array $basket = ['surti-sev|500' => 2, 'surti-sev|250' => 1], array $overrides = [])
    {
        return $this->withSession(['cart' => $basket, 'locale' => 'en'])->from('/checkout')->post('/orders', $this->details($overrides));
    }

    public function test_a_valid_checkout_saves_the_order_and_takes_stock(): void
    {
        $this->placeOrder()->assertRedirectContains('/thank-you')->assertSessionHas('cart', []);

        // 2 × ₹200 + 1 × ₹100 = ₹500, plus the default ₹50 delivery.
        $order = Order::query()->sole();
        $this->assertEquals([500, 50, 550], [$order->subtotal, $order->delivery_charge, $order->total]);
        $this->assertSame('new', $order->status);
        $this->assertCount(2, $order->items);
        $this->assertSame(['250' => 9, '500' => 3, '1000' => 2], array_map('intval', $this->sev->fresh()->stock));

        $this->get('/order/'.$order->number.'/thank-you')->assertOk()->assertSee($order->number);
    }

    public function test_the_area_charge_is_used_for_its_pincode(): void
    {
        $this->placeOrder(overrides: ['pincode' => '395007'])->assertRedirectContains('/thank-you');
        $this->assertEquals([30, 530], [Order::query()->sole()->delivery_charge, Order::query()->sole()->total]);
    }

    public function test_prices_sent_by_the_browser_are_ignored(): void
    {
        $this->placeOrder(['surti-sev|1000' => 2], ['price' => 1, 'subtotal' => 2, 'delivery' => 0, 'total' => 2])
            ->assertRedirectContains('/thank-you');
        $order = Order::query()->sole();
        $this->assertEquals(850, $order->total);
        $this->assertEquals(400, $order->items->first()->unit_price);
    }

    public function test_an_order_below_the_minimum_is_rejected(): void
    {
        $this->placeOrder(['surti-sev|250' => 1])->assertRedirect('/checkout')->assertSessionHas('checkout_error');
        $this->assertSame(0, Order::query()->count());
        $this->assertSame(10, $this->sev->fresh()->stockFor(250));
    }

    public function test_a_pincode_outside_the_delivery_area_is_rejected(): void
    {
        $this->placeOrder(overrides: ['pincode' => '400001'])->assertSessionHas('checkout_error', __('dn.pin.bad', [], 'en'));
        $this->assertSame(0, Order::query()->count());
    }

    public function test_more_packs_than_in_stock_are_rejected_without_touching_stock(): void
    {
        $this->placeOrder(['surti-sev|500' => 2, 'surti-sev|1000' => 3])->assertSessionHas('checkout_error');
        $this->assertStringContainsString('Surti Sev', session('checkout_error'));
        $this->assertSame(0, Order::query()->count());
        $this->assertSame(5, $this->sev->fresh()->stockFor(500));
    }

    public function test_hidden_unknown_and_unsold_packs_drop_out_of_the_basket(): void
    {
        $this->placeOrder(['no-such-thing|500' => 5])->assertRedirect('/checkout');

        $this->sev->update(['weights' => [250, 1000]]);
        $this->placeOrder(['surti-sev|500' => 3])->assertRedirect('/checkout');

        $this->sev->update(['weights' => [250, 500, 1000], 'is_active' => false]);
        $this->placeOrder()->assertRedirect('/checkout');
        $this->assertSame(0, Order::query()->count());
    }

    public function test_invalid_details_are_rejected(): void
    {
        $this->placeOrder(overrides: ['phone' => '12345', 'name' => '', 'key' => 'short'])
            ->assertRedirect('/checkout')->assertSessionHasErrors(['phone', 'name', 'key']);
        $this->assertSame(0, Order::query()->count());
    }

    public function test_an_empty_basket_goes_back_to_checkout(): void
    {
        $this->placeOrder([])->assertRedirect('/checkout');
        $this->assertSame(0, Order::query()->count());
    }

    public function test_submitting_twice_with_one_key_makes_one_order(): void
    {
        $this->placeOrder()->assertRedirectContains('/thank-you');
        $this->placeOrder()->assertRedirectContains('/thank-you');

        $this->assertSame(1, Order::query()->count());
        $this->assertSame(3, $this->sev->fresh()->stockFor(500)); // taken once
    }

    public function test_a_signed_in_customer_owns_the_order_and_keeps_the_address(): void
    {
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user)->withSession(['locale' => 'en'])->post('/cart', ['id' => 'surti-sev', 'w' => 500, 'q' => 3]);
        $this->post('/orders', $this->details())->assertRedirectContains('/thank-you');

        $this->assertSame($user->id, Order::query()->sole()->user_id);
        $this->assertSame(['9876543210', '395001'], [$user->fresh()->phone, $user->fresh()->pincode]);
        $this->get('/account')->assertOk()->assertSee(Order::query()->sole()->number);
    }

    public function test_checkout_needs_a_csrf_token_outside_tests(): void
    {
        $this->assertContains(
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            app(\Illuminate\Contracts\Http\Kernel::class)->getMiddlewareGroups()['web'],
        );
        $this->get('/checkout')->assertOk()->assertSee('name="csrf-token"', false);
    }
}
