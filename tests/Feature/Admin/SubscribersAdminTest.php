<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscribersAdminTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(): void
    {
        $this->actingAs(Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']), 'admin');
    }

    private function seedList(): void
    {
        NewsletterSubscriber::query()->create(['email' => 'ravi@example.com', 'name' => 'Ravi', 'locale' => 'gu']);
        NewsletterSubscriber::query()->create(['email' => 'meena@example.com', 'name' => '=HYPERLINK("x")', 'locale' => 'en']);
    }

    public function test_guests_cannot_see_subscribers(): void
    {
        $this->get('/admin/subscribers')->assertRedirect('/admin/login');
        $this->get('/admin/subscribers/export')->assertRedirect('/admin/login');
    }

    public function test_the_empty_list_explains_itself(): void
    {
        $this->signIn();
        $this->get('/admin/subscribers')->assertOk()->assertSee('No subscribers yet')->assertDontSee('Export CSV');
    }

    public function test_the_list_searches_and_filters_by_language(): void
    {
        $this->signIn();
        $this->seedList();

        $this->get('/admin/subscribers')->assertOk()->assertSee('ravi@example.com')->assertSee('meena@example.com');
        $this->get('/admin/subscribers?q=ravi')->assertSee('ravi@example.com')->assertDontSee('meena@example.com');
        $this->get('/admin/subscribers?lang=en')->assertSee('meena@example.com')->assertDontSee('ravi@example.com');
        $this->get('/admin/subscribers?q=nobody')->assertSee('Nothing matches');
        $this->get('/admin/subscribers?lang=fr')->assertSessionHasErrors('lang');
    }

    public function test_the_export_is_a_safe_csv(): void
    {
        $this->signIn();
        $this->seedList();

        $csv = $this->get('/admin/subscribers/export?lang=en')->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8')->streamedContent();

        $this->assertStringStartsWith("email,name,language,joined\n", $csv);
        $this->assertStringContainsString("meena@example.com,\"'=HYPERLINK(\"\"x\"\")\",en,", $csv);
        $this->assertStringNotContainsString('ravi@example.com', $csv);
    }

    public function test_a_subscriber_can_be_removed(): void
    {
        $this->signIn();
        $this->seedList();
        $ravi = NewsletterSubscriber::query()->where('email', 'ravi@example.com')->sole();

        $this->delete("/admin/subscribers/{$ravi->id}")->assertRedirect()->assertSessionHas('status');
        $this->assertSame(['meena@example.com'], NewsletterSubscriber::query()->pluck('email')->all());
    }

    public function test_the_storefront_sign_up_lands_in_the_list(): void
    {
        $this->withSession(['locale' => 'hi'])->post('/newsletter', ['email' => 'New@Example.com', 'from' => 'footer'])->assertRedirect();
        $this->assertSame('hi', NewsletterSubscriber::query()->where('email', 'new@example.com')->value('locale'));
    }
}
