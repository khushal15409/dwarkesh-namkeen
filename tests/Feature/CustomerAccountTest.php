<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    use RefreshDatabase;

    private function customer(array $attributes = []): User
    {
        return User::factory()->create(['email' => 'ravi@example.com', 'password' => 'secret-pass', 'phone' => '9876543210'] + $attributes);
    }

    private function order(string $number, ?int $userId = null): Order
    {
        return Order::query()->create([
            'number' => $number, 'idempotency_key' => $number.'-key-0000000000', 'user_id' => $userId,
            'customer_name' => 'Ravi', 'customer_phone' => '9876543210', 'address' => 'Surat', 'pincode' => '395001',
            'subtotal' => 500, 'delivery_charge' => 0, 'total' => 500,
        ]);
    }

    private function registration(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Ravi Patel', 'email' => 'Ravi@Example.com', 'phone' => '98765 43210',
            'password' => 'secret-pass', 'password_confirmation' => 'secret-pass',
        ], $overrides);
    }

    public function test_a_shopper_can_register_and_is_signed_in(): void
    {
        $this->post('/register', $this->registration())->assertRedirect('/account');

        $user = User::query()->sole();
        $this->assertSame(['ravi@example.com', '9876543210'], [$user->email, $user->phone]);
        $this->assertAuthenticatedAs($user);
        $this->get('/account')->assertOk()->assertSee('Ravi Patel');
    }

    public function test_registration_checks_phone_email_and_password(): void
    {
        $this->customer();
        $this->post('/register', $this->registration(['phone' => '12345', 'password_confirmation' => 'other-pass']))
            ->assertSessionHasErrorsIn('register', ['email', 'phone', 'password']);
        $this->assertGuest();
    }

    public function test_login_and_logout(): void
    {
        $user = $this->customer();
        $this->post('/login', ['email' => 'ravi@example.com', 'password' => 'wrong-pass'])->assertSessionHasErrorsIn('login', ['email']);
        $this->assertGuest();

        $this->post('/login', ['email' => 'ravi@example.com', 'password' => 'secret-pass'])->assertRedirect('/account');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        $this->customer();
        foreach (range(1, 5) as $ignored) {
            $this->post('/login', ['email' => 'ravi@example.com', 'password' => 'wrong-pass']);
        }
        $this->post('/login', ['email' => 'ravi@example.com', 'password' => 'secret-pass'])->assertSessionHasErrorsIn('login', ['email']);
        $this->assertGuest();
    }

    public function test_a_blocked_customer_cannot_sign_in_and_is_signed_out(): void
    {
        $user = $this->customer(['blocked_at' => now()]);
        $this->post('/login', ['email' => 'ravi@example.com', 'password' => 'secret-pass'])->assertSessionHasErrorsIn('login', ['email']);
        $this->assertGuest();

        $this->actingAs($user)->get('/shop')->assertRedirect('/account');
        $this->assertGuest();
    }

    public function test_a_password_can_be_reset(): void
    {
        Notification::fake();
        $user = $this->customer();

        $this->post('/forgot-password', ['email' => 'ravi@example.com'])->assertSessionHasNoErrors();
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $mail) {
            $this->get('/reset-password/'.$mail->token.'?email=ravi@example.com')->assertOk();
            $this->post('/reset-password', [
                'token' => $mail->token, 'email' => 'ravi@example.com', 'password' => 'brand-new-pass', 'password_confirmation' => 'brand-new-pass',
            ])->assertSessionHasNoErrors();

            return true;
        });
        $this->assertTrue(Hash::check('brand-new-pass', $user->fresh()->password));
    }

    public function test_the_profile_can_be_updated(): void
    {
        $user = $this->customer();
        $this->actingAs($user)->put('/account', ['name' => 'Ravi P', 'phone' => '9123456789', 'address' => '4 Station Road, Surat', 'pincode' => '395003'])
            ->assertSessionHasNoErrors();
        $this->assertSame(['Ravi P', '9123456789', '395003'], [$user->fresh()->name, $user->fresh()->phone, $user->fresh()->pincode]);

        $this->put('/account', ['name' => 'Ravi P', 'phone' => '555'])->assertSessionHasErrors('phone');
        $this->post('/logout');
        $this->put('/account', ['name' => 'X'])->assertRedirect('/account');
    }

    public function test_the_guest_basket_is_merged_on_login(): void
    {
        $category = Category::query()->create(['slug' => 'sev', 'name_gu' => 'સેવ', 'name_en' => 'Sev', 'sort_order' => 1]);
        Product::query()->create([
            'category_id' => $category->id, 'slug' => 'surti-sev', 'name_gu' => 'સુરતી સેવ', 'name_en' => 'Surti Sev',
            'price_per_kg' => 400, 'mrp_per_kg' => 400, 'weights' => [500], 'stock' => [500 => 9],
        ]);
        $user = $this->customer(['cart' => ['surti-sev|500' => 1]]);

        $this->withSession(['cart' => ['surti-sev|500' => 2], 'wishlist' => ['surti-sev']])
            ->post('/login', ['email' => 'ravi@example.com', 'password' => 'secret-pass']);

        $this->assertSame(['surti-sev|500' => 3], $user->fresh()->cart);
        $this->assertSame(['surti-sev'], $user->fresh()->wishlist);
    }

    public function test_the_account_lists_only_the_customers_orders(): void
    {
        $user = $this->customer();
        $mine = $this->order('DN-1001', $user->id);
        $other = $this->order('DN-1002');

        $this->actingAs($user)->get('/account')->assertOk()->assertSee($mine->number)->assertDontSee($other->number);
    }
}
