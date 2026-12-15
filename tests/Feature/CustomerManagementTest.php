<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Order;
use App\Models\User;
use App\Services\StoreSettings;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CustomerManagementTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->admin = Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']);
    }

    private function customer(array $attributes = []): User
    {
        return User::query()->create($attributes + ['name' => 'Ravi Patel', 'email' => 'ravi@example.com', 'phone' => '9876543210', 'password' => 'old-password-1']);
    }

    public function test_admin_adds_a_customer_and_emails_a_set_password_link(): void
    {
        $this->actingAs($this->admin, 'admin')->post('/admin/customers', [
            'name' => 'Meena Shah', 'email' => 'MEENA@example.com', 'phone' => '98765 11111', 'address' => 'Adajan, Surat', 'pincode' => '395009', 'send_invite' => '1',
        ])->assertRedirect()->assertSessionHas('status');

        $meena = User::query()->where('email', 'meena@example.com')->sole();
        $this->assertSame('9876511111', $meena->phone);
        Notification::assertSentTo($meena, ResetPassword::class);
    }

    public function test_admin_edits_details_and_duplicates_are_refused(): void
    {
        $ravi = $this->customer();
        $other = $this->customer(['email' => 'other@example.com', 'phone' => '9000000000']);

        $this->actingAs($this->admin, 'admin')->put("/admin/customers/{$other->id}", ['name' => 'Other', 'email' => 'ravi@example.com', 'phone' => '9876543210'])
            ->assertSessionHasErrors(['email', 'phone']);

        $this->actingAs($this->admin, 'admin')->put("/admin/customers/{$ravi->id}", ['name' => 'Ravi P', 'email' => 'ravi@example.com', 'phone' => '9123456789', 'address' => 'Vesu, Surat', 'pincode' => '395007'])
            ->assertRedirect("/admin/customers/{$ravi->id}");
        $this->assertEquals(['Ravi P', '9123456789', '395007'], [$ravi->fresh()->name, $ravi->fresh()->phone, $ravi->fresh()->pincode]);
    }

    public function test_admin_sends_a_reset_link_and_sets_a_password(): void
    {
        $ravi = $this->customer();

        $this->actingAs($this->admin, 'admin')->post("/admin/customers/{$ravi->id}/reset-link")->assertSessionHas('status');
        Notification::assertSentTo($ravi, ResetPassword::class);

        $this->actingAs($this->admin, 'admin')->put("/admin/customers/{$ravi->id}/password", ['password' => 'short', 'password_confirmation' => 'short'])->assertSessionHasErrors('password');
        $this->actingAs($this->admin, 'admin')->put("/admin/customers/{$ravi->id}/password", ['password' => 'brand-new-pass', 'password_confirmation' => 'brand-new-pass'])->assertSessionHas('status');
        $this->assertTrue(Hash::check('brand-new-pass', $ravi->fresh()->password));
    }

    public function test_deleting_anonymises_the_customer_and_keeps_orders(): void
    {
        $ravi = $this->customer();
        $order = Order::query()->create([
            'user_id' => $ravi->id, 'number' => 'DN2612150001', 'idempotency_key' => 'k-000000000000000001', 'customer_name' => 'Ravi Patel',
            'customer_phone' => '9876543210', 'address' => 'Vesu', 'pincode' => '395007', 'subtotal' => 500, 'delivery_charge' => 50, 'total' => 550,
        ]);

        $this->actingAs($this->admin, 'admin')->delete("/admin/customers/{$ravi->id}")->assertRedirect('/admin/customers');

        $gone = User::withTrashed()->find($ravi->id);
        $this->assertTrue($gone->trashed());
        $this->assertEquals(['Deleted customer', null], [$gone->name, $gone->phone]);
        $this->assertSame($ravi->id, $order->fresh()->user_id);
        $this->assertSame('Ravi Patel', $order->fresh()->customer_name);
        $this->actingAs($this->admin, 'admin')->get('/admin/customers')->assertDontSee('ravi@example.com');

        // The email is free for a new account, and nothing personal is left to sign in with.
        $this->assertFalse(User::withTrashed()->where('email', 'ravi@example.com')->exists());
    }

    public function test_the_list_filters_by_status_and_exports_csv(): void
    {
        $this->customer();
        $this->customer(['name' => 'Blocked Bina', 'email' => 'bina@example.com', 'phone' => '9000000001'])->forceFill(['blocked_at' => now()])->save();

        $this->actingAs($this->admin, 'admin')->get('/admin/customers?status=blocked')->assertOk()->assertSee('Blocked Bina')->assertDontSee('ravi@example.com');
        $this->actingAs($this->admin, 'admin')->get('/admin/customers?status=active')->assertOk()->assertSee('ravi@example.com')->assertDontSee('bina@example.com');

        $csv = $this->actingAs($this->admin, 'admin')->get('/admin/customers/export?status=blocked')->assertOk()->streamedContent();
        $this->assertStringContainsString('bina@example.com', $csv);
        $this->assertStringContainsString('blocked', $csv);
        $this->assertStringNotContainsString('ravi@example.com', $csv);
    }

    public function test_customers_log_in_with_email_or_mobile(): void
    {
        $this->customer();

        $this->post('/login', ['email' => '+91 98765 43210', 'password' => 'old-password-1'])->assertRedirect('/account');
        $this->assertAuthenticated('web');
        $this->post('/logout');

        $this->post('/login', ['email' => 'RAVI@example.com', 'password' => 'old-password-1'])->assertRedirect('/account');
        $this->assertAuthenticated('web');
        $this->post('/logout');

        $this->post('/login', ['email' => '12345', 'password' => 'old-password-1'])->assertSessionHasErrors('email', null, 'login');
        $this->assertGuest('web');
    }

    public function test_customers_change_their_password_with_the_current_one(): void
    {
        $ravi = $this->customer();

        $this->actingAs($ravi)->put('/account/password', ['current_password' => 'wrong', 'password' => 'new-password-9', 'password_confirmation' => 'new-password-9'])
            ->assertSessionHasErrors('current_password', null, 'password');
        $this->actingAs($ravi)->put('/account/password', ['current_password' => 'old-password-1', 'password' => 'new-password-9', 'password_confirmation' => 'new-password-9'])
            ->assertRedirect('/account?tab=security');
        $this->assertTrue(Hash::check('new-password-9', $ravi->fresh()->password));
        $this->actingAs($ravi)->get('/account?tab=security')->assertOk()->assertSee('pwCurrent', false);
    }

    public function test_registration_can_be_closed(): void
    {
        app(StoreSettings::class)->save(['registration_open' => false]);

        $this->get('/account')->assertOk()->assertDontSee('tabReg', false);
        $this->post('/register', ['name' => 'New', 'email' => 'new@example.com', 'phone' => '9888888888', 'password' => 'password-123', 'password_confirmation' => 'password-123'])
            ->assertSessionHasErrors('email', null, 'register');
        $this->assertSame(0, User::query()->count());
    }

    public function test_without_guest_checkout_shoppers_log_in_and_return_to_checkout(): void
    {
        app(StoreSettings::class)->save(['guest_checkout' => false]);
        $this->customer();

        $this->get('/checkout')->assertRedirect('/account');
        $this->post('/orders', [])->assertRedirect('/account');
        $this->post('/login', ['email' => 'ravi@example.com', 'password' => 'old-password-1'])->assertRedirect('/checkout');
        $this->get('/checkout')->assertOk();
    }
}
