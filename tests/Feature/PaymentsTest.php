<?php

namespace Tests\Feature;

use App\Mail\NewOrderAlert;
use App\Mail\OrderPlaced;
use App\Mail\PaymentReceived;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Services\StoreSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PaymentsTest extends TestCase
{
    use RefreshDatabase;

    private Product $sev;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Mail::fake();
        config(['services.razorpay' => ['key_id' => 'rzp_test_key', 'key_secret' => 'test_secret', 'webhook_secret' => 'hook_secret']]);

        $category = Category::query()->create(['slug' => 'sev', 'name_gu' => 'સેવ', 'name_en' => 'Sev', 'sort_order' => 1]);
        $this->sev = Product::query()->create([
            'category_id' => $category->id, 'slug' => 'surti-sev', 'name_gu' => 'સુરતી સેવ', 'name_en' => 'Surti Sev',
            'price_per_kg' => 400, 'mrp_per_kg' => 440, 'weights' => [250, 500, 1000], 'stock' => [250 => 10, 500 => 5, 1000 => 2],
        ]);
        app(StoreSettings::class)->save([
            'min_order' => 500, 'delivery_charge' => 50, 'service_pincodes' => ['395001'],
            'online_enabled' => true, 'email' => 'shop@dwarkesh.test',
        ]);
    }

    private function placeOnline(array $extra = [])
    {
        return $this->withSession(['cart' => ['surti-sev|500' => 2, 'surti-sev|250' => 1], 'locale' => 'en'])->post('/orders', array_replace([
            'key' => 'test-key-000000000001', 'name' => 'Ravi Patel', 'phone' => '9876543210', 'email' => 'ravi@example.com',
            'address' => '12 Ghod Dod Road, Surat', 'pincode' => '395001', 'pay' => 'online',
        ], $extra));
    }

    private function fakeGatewayOrder(): void
    {
        Http::fake(['api.razorpay.com/v1/orders' => fn (Request $r) => Http::response(['id' => 'order_TEST1', 'amount' => $r['amount'], 'currency' => 'INR'])]);
    }

    private function signedWebhook(array $payload, string $secret = 'hook_secret')
    {
        $body = json_encode($payload);

        return $this->call('POST', '/webhooks/razorpay', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => hash_hmac('sha256', $body, $secret),
        ], $body);
    }

    private function capturedEvent(int $amount = 55000): array
    {
        return ['event' => 'payment.captured', 'payload' => ['payment' => ['entity' => ['id' => 'pay_TEST1', 'order_id' => 'order_TEST1', 'amount' => $amount]]]];
    }

    public function test_online_payment_is_hidden_without_keys_and_cod_still_works(): void
    {
        config(['services.razorpay.key_id' => '', 'services.razorpay.key_secret' => '']);

        $this->withSession(['cart' => ['surti-sev|500' => 2]])->get('/checkout')->assertOk()->assertDontSee('payOnline', false)->assertSee('payCod', false);
        $this->placeOnline()->assertSessionHasErrors('pay');
        $this->assertSame(0, Order::query()->count());

        $this->placeOnline(['pay' => 'cod'])->assertRedirectContains('/thank-you');
        $this->assertSame('cod', Order::query()->sole()->payment_method);
        Mail::assertQueued(OrderPlaced::class);
        Mail::assertQueued(NewOrderAlert::class);
    }

    public function test_the_gateway_order_uses_the_server_total_and_stock_is_taken_once(): void
    {
        $this->fakeGatewayOrder();

        $this->placeOnline(['total' => 1, 'amount' => 100])->assertRedirectContains('/pay');
        $order = Order::query()->sole();
        $this->assertEquals([550, 'online', 'pending'], [$order->total, $order->payment_method, $order->payment_status]);

        $this->get('/order/'.$order->number.'/pay')->assertOk()->assertSee('order_TEST1');
        $this->get('/order/'.$order->number.'/pay')->assertOk(); // second visit reuses the gateway order
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $r) => $r['amount'] === 55000 && $r['currency'] === 'INR' && $r['receipt'] === $order->number);
        $this->assertSame(['250' => 9, '500' => 3, '1000' => 2], array_map('intval', $this->sev->fresh()->stock));
    }

    public function test_a_valid_signature_marks_the_order_paid_once(): void
    {
        $this->fakeGatewayOrder();
        $this->placeOnline();
        $order = Order::query()->sole();
        $this->get('/order/'.$order->number.'/pay');

        $post = fn () => $this->post('/order/'.$order->number.'/pay', [
            'razorpay_order_id' => 'order_TEST1', 'razorpay_payment_id' => 'pay_TEST1',
            'razorpay_signature' => hash_hmac('sha256', 'order_TEST1|pay_TEST1', 'test_secret'),
        ]);
        $post()->assertRedirectContains('/thank-you');
        $post()->assertRedirectContains('/thank-you');

        $order->refresh();
        $this->assertEquals(['paid', 'pay_TEST1'], [$order->payment_status, $order->razorpay_payment_id]);
        $this->assertNotNull($order->paid_at);
        Mail::assertQueued(PaymentReceived::class, 1);
        $this->assertSame(['250' => 9, '500' => 3, '1000' => 2], array_map('intval', $this->sev->fresh()->stock));
    }

    public function test_an_invalid_signature_leaves_the_order_unpaid(): void
    {
        $this->fakeGatewayOrder();
        $this->placeOnline();
        $order = Order::query()->sole();
        $this->get('/order/'.$order->number.'/pay');

        $this->post('/order/'.$order->number.'/pay', [
            'razorpay_order_id' => 'order_TEST1', 'razorpay_payment_id' => 'pay_TEST1', 'razorpay_signature' => str_repeat('a', 64),
        ])->assertRedirect('/order/'.$order->number.'/pay')->assertSessionHas('pay_error');

        $this->assertSame('pending', $order->fresh()->payment_status);
        Mail::assertNotQueued(PaymentReceived::class);
    }

    public function test_another_browser_cannot_open_the_pay_page(): void
    {
        $this->fakeGatewayOrder();
        $this->placeOnline();
        $number = Order::query()->sole()->number;

        $this->flushSession();
        $this->get('/order/'.$number.'/pay')->assertNotFound();
    }

    public function test_webhooks_check_the_signature_and_are_idempotent(): void
    {
        $this->fakeGatewayOrder();
        $this->placeOnline();
        $order = Order::query()->sole();
        $this->get('/order/'.$order->number.'/pay');

        $this->signedWebhook($this->capturedEvent(), 'wrong_secret')->assertStatus(400);
        $this->signedWebhook($this->capturedEvent(100))->assertOk();
        $this->assertSame('pending', $order->fresh()->payment_status, 'a different amount is not accepted');

        $this->signedWebhook($this->capturedEvent())->assertOk();
        $this->signedWebhook($this->capturedEvent())->assertOk();
        $this->assertSame('paid', $order->fresh()->payment_status);
        Mail::assertQueued(PaymentReceived::class, 1);

        // A late failure event for an earlier attempt does not undo the payment.
        $this->signedWebhook(['event' => 'payment.failed', 'payload' => ['payment' => ['entity' => ['id' => 'pay_OLD', 'order_id' => 'order_TEST1']]]])->assertOk();
        $this->assertSame('paid', $order->fresh()->payment_status);

        $refund = ['event' => 'refund.processed', 'payload' => ['refund' => ['entity' => ['id' => 'rfnd_1', 'payment_id' => 'pay_TEST1']]]];
        $this->signedWebhook($refund)->assertOk();
        $this->signedWebhook($refund)->assertOk();
        $this->assertEquals(['refunded', 'rfnd_1'], [$order->fresh()->payment_status, $order->fresh()->razorpay_refund_id]);
    }

    public function test_a_failed_payment_can_be_retried(): void
    {
        $this->fakeGatewayOrder();
        $this->placeOnline();
        $order = Order::query()->sole();
        $this->get('/order/'.$order->number.'/pay');

        $this->signedWebhook(['event' => 'payment.failed', 'payload' => ['payment' => ['entity' => ['id' => 'pay_BAD', 'order_id' => 'order_TEST1']]]])->assertOk();
        $this->assertSame('failed', $order->fresh()->payment_status);
        $this->get('/order/'.$order->number.'/pay')->assertOk()->assertSee(__('dn.pay.err.failed'));

        $this->signedWebhook($this->capturedEvent())->assertOk();
        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    public function test_admin_can_refund_a_paid_online_order(): void
    {
        $this->fakeGatewayOrder();
        $this->placeOnline();
        $order = Order::query()->sole();
        $this->get('/order/'.$order->number.'/pay');
        $admin = Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']);

        $this->actingAs($admin, 'admin')->post("/admin/orders/{$order->id}/refund")->assertSessionHas('error');

        $this->signedWebhook($this->capturedEvent());
        Http::fake(['api.razorpay.com/v1/payments/pay_TEST1/refund' => Http::response(['id' => 'rfnd_9', 'status' => 'processed'])]);
        $this->actingAs($admin, 'admin')->get("/admin/orders/{$order->id}")->assertOk()->assertSee('Refund ₹550');
        $this->actingAs($admin, 'admin')->post("/admin/orders/{$order->id}/refund")->assertSessionHas('status');

        Http::assertSent(fn (Request $r) => str_ends_with($r->url(), '/payments/pay_TEST1/refund') && $r['amount'] === 55000);
        $this->assertEquals(['refunded', 'rfnd_9'], [$order->fresh()->payment_status, $order->fresh()->razorpay_refund_id]);
        $this->actingAs($admin, 'admin')->get('/admin/orders?payment=refunded')->assertOk()->assertSee($order->number);
    }

    public function test_online_payment_cannot_be_switched_on_without_keys(): void
    {
        config(['services.razorpay.key_id' => '']);
        $admin = Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']);
        $settings = app(StoreSettings::class)->all();

        $input = ['brand' => 'Dwarkesh Namkeen', 'min_order' => 500, 'delivery_charge' => 50, 'service_city' => 'Surat', 'service_pincodes' => '395001'];
        $this->actingAs($admin, 'admin')->put('/admin/settings', $input + ['cod_enabled' => '1', 'online_enabled' => '1'])->assertSessionHasErrors('online_enabled');
        $this->actingAs($admin, 'admin')->put('/admin/settings', $input + ['cod_enabled' => '0', 'online_enabled' => '0'])->assertSessionHasErrors('cod_enabled');
        $this->assertSame($settings['cod_enabled'], app(StoreSettings::class)->get('cod_enabled'));
    }
}
