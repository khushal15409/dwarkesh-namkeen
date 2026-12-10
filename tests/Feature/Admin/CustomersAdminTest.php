<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomersAdminTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(): void
    {
        $this->actingAs(Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']), 'admin');
    }

    private function order(User $user, string $number, int $total, string $status = 'new'): Order
    {
        return Order::query()->create([
            'number' => $number, 'idempotency_key' => $number.'-key-0000000000', 'user_id' => $user->id, 'status' => $status,
            'customer_name' => $user->name, 'customer_phone' => '9876543210', 'address' => '7 Ring Road, Surat', 'pincode' => '395002',
            'subtotal' => $total, 'delivery_charge' => 0, 'total' => $total,
        ]);
    }

    public function test_guests_cannot_see_customers(): void
    {
        $this->get('/admin/customers')->assertRedirect('/admin/login');
    }

    public function test_the_empty_list_explains_itself(): void
    {
        $this->signIn();
        $this->get('/admin/customers')->assertOk()->assertSee('No customers yet');
        $this->get('/admin/customers?q=zzz')->assertOk()->assertSee('No customers yet');
    }

    public function test_the_list_shows_orders_and_spend_and_searches(): void
    {
        $this->signIn();
        $ravi = User::factory()->create(['name' => 'Ravi Patel', 'email' => 'ravi@example.com', 'phone' => '9876543210']);
        User::factory()->create(['name' => 'Meena Shah', 'email' => 'meena@example.com', 'phone' => '9123456789']);
        $this->order($ravi, 'DN-1001', 500);
        $this->order($ravi, 'DN-1002', 250);
        $this->order($ravi, 'DN-1003', 900, 'cancelled');

        $this->get('/admin/customers')->assertOk()->assertSee('Ravi Patel')->assertSee('Meena Shah')->assertSee('₹750');
        $this->get('/admin/customers?q=meena@')->assertSee('Meena Shah')->assertDontSee('Ravi Patel');
        $this->get('/admin/customers?q=98765')->assertSee('Ravi Patel')->assertDontSee('Meena Shah');
        $this->get('/admin/customers?q=nobody')->assertSee('Nothing matches');
    }

    public function test_the_detail_page_links_each_order(): void
    {
        $this->signIn();
        $ravi = User::factory()->create(['name' => 'Ravi Patel', 'address' => '12 Ghod Dod Road', 'pincode' => '395001']);
        $order = $this->order($ravi, 'DN-1001', 500);

        $this->get("/admin/customers/{$ravi->id}")->assertOk()
            ->assertSee('12 Ghod Dod Road')->assertSee('7 Ring Road, Surat')
            ->assertSee(route('admin.orders.show', $order), false);
        $this->get('/admin/customers/999')->assertNotFound();
    }

    public function test_a_customer_can_be_blocked_and_unblocked(): void
    {
        $this->signIn();
        $ravi = User::factory()->create(['email' => 'ravi@example.com', 'password' => 'secret-pass']);

        $this->patch("/admin/customers/{$ravi->id}/block", ['blocked' => 1])->assertRedirect()->assertSessionHas('status');
        $this->assertTrue($ravi->fresh()->isBlocked());

        $this->patch("/admin/customers/{$ravi->id}/block", ['blocked' => 0]);
        $this->assertFalse($ravi->fresh()->isBlocked());
        $this->patch("/admin/customers/{$ravi->id}/block", ['blocked' => 'maybe'])->assertSessionHasErrors('blocked');
    }
}
