<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use App\Services\StoreSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrdersAdminTest extends TestCase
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
        app(StoreSettings::class)->save(['min_order' => 100, 'service_pincodes' => ['395001']]);
        $this->actingAs(Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']), 'admin');
    }

    private function placeOrder(string $key = 'admin-test-key-00001', string $name = 'Ravi Patel', string $phone = '9876543210'): Order
    {
        [$order] = app(OrderService::class)->place([
            'key' => $key, 'name' => $name, 'phone' => $phone, 'address' => '12 Ghod Dod Road', 'pincode' => '395001',
            'items' => [['id' => 'surti-sev', 'w' => 500, 'q' => 2]],
        ]);

        return $order;
    }

    public function test_the_list_shows_orders_with_search_status_filter_and_new_badge(): void
    {
        $ravi = $this->placeOrder();
        $meera = $this->placeOrder('admin-test-key-00002', 'Meera Shah', '9123456780');
        $meera->update(['status' => 'delivered']);

        $this->get(route('admin.orders.index'))->assertOk()->assertSee($ravi->number)->assertSee($meera->number)
            ->assertSee('1<span class="sr-only"> new</span>', false);
        $this->get(route('admin.orders.index', ['q' => 'meera']))->assertSee($meera->number)->assertDontSee($ravi->number);
        $this->get(route('admin.orders.index', ['q' => '98765']))->assertSee($ravi->number)->assertDontSee($meera->number);
        $this->get(route('admin.orders.index', ['status' => 'new']))->assertSee($ravi->number)->assertDontSee($meera->number);
        $this->get(route('admin.orders.index', ['from' => now()->addDays(2)->toDateString()]))->assertSee('Nothing matches');
    }

    public function test_the_list_has_an_empty_state(): void
    {
        $this->get(route('admin.orders.index'))->assertOk()->assertSee('No orders yet');
    }

    public function test_the_detail_page_shows_items_customer_and_whatsapp_link(): void
    {
        $order = $this->placeOrder();

        $this->get(route('admin.orders.show', $order))->assertOk()
            ->assertSee('Surti Sev')->assertSee('Ravi Patel')->assertSee('https://wa.me/919876543210', false)->assertSee('₹400');
    }

    public function test_status_can_be_changed(): void
    {
        $order = $this->placeOrder();

        $this->patch(route('admin.orders.update', $order), ['status' => 'packed'])->assertRedirect(route('admin.orders.show', $order));
        $this->assertSame('packed', $order->fresh()->status);
        $this->patch(route('admin.orders.update', $order), ['status' => 'lost'])->assertSessionHasErrors('status');
    }

    public function test_cancel_puts_stock_back_only_once(): void
    {
        $order = $this->placeOrder();
        $this->assertSame(3, $this->sev->fresh()->stockFor(500));

        $this->patch(route('admin.orders.update', $order), ['status' => 'cancelled']);
        $this->assertSame(5, $this->sev->fresh()->stockFor(500));
        $this->assertNotNull($order->fresh()->restocked_at);

        // Cancelling again, or trying to reopen, changes nothing.
        $this->patch(route('admin.orders.update', $order), ['status' => 'cancelled'])->assertSessionHas('error');
        $this->patch(route('admin.orders.update', $order), ['status' => 'new']);
        app(OrderService::class)->changeStatus($order, 'cancelled');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(5, $this->sev->fresh()->stockFor(500));
    }

    public function test_guests_cannot_see_orders(): void
    {
        auth('admin')->logout();
        $this->get(route('admin.orders.index'))->assertRedirect(route('admin.login'));
    }
}
