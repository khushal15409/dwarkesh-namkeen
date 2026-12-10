<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Banner;
use App\Models\Faq;
use App\Models\SiteText;
use App\Support\Locale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebsiteContentTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = Admin::query()->create(['name' => 'Owner Bhai', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']);
    }

    private function banner(array $data = []): array
    {
        return $data + ['placement' => 'promo', 'tone' => 'green', 'link' => '/shop/sev', 'sort_order' => 1, 'is_active' => 1,
            'title_gu' => 'ખાસ ઓફર', 'title_en' => 'Big Diwali Offer', 'eyebrow_en' => 'Limited', 'points_en' => "Fresh\nCrunchy", 'cta_en' => 'Grab it'];
    }

    public function test_every_admin_page_opens_for_a_signed_in_admin(): void
    {
        $this->actingAs($this->admin, 'admin');
        foreach (['/admin', '/admin?range=7', '/admin?range=90', '/admin/banners', '/admin/banners/create?placement=promo', '/admin/faqs', '/admin/faqs/create',
            '/admin/website-text', '/admin/account', '/admin/orders', '/admin/products', '/admin/settings'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin')->assertSee('Good')->assertSee('Recent orders')->assertSee('Running low');
    }

    public function test_the_migrated_banners_and_faqs_reach_the_website(): void
    {
        $this->assertSame(3, Banner::query()->where('placement', 'hero')->count());
        $this->assertSame(3, Banner::query()->where('placement', 'promo')->count());
        $this->assertSame(5, Faq::query()->count());
        $this->get('/')->assertOk()->assertSee('dn-hero-swiper', false)->assertSee('dn-promo-card', false);
    }

    public function test_banners_are_added_shown_hidden_and_checked(): void
    {
        $this->actingAs($this->admin, 'admin');
        Banner::query()->where('placement', 'promo')->delete();

        $this->post('/admin/banners', $this->banner())->assertRedirect('/admin/banners');
        $this->withSession([Locale::SESSION_KEY => 'en'])->get('/')->assertSee('Big Diwali Offer')->assertSee('Grab it')->assertSee('Crunchy')->assertSee(url('/shop/sev'));

        Banner::query()->where('placement', 'promo')->update(['is_active' => false]);
        \App\Services\SiteContent::flush(); // a mass update skips model events
        $this->get('/')->assertDontSee('ખાસ ઓફર')->assertDontSee('dn-promo-card', false);

        $this->post('/admin/banners', $this->banner(['tone' => 'gold', 'link' => 'javascript:alert(1)', 'title_en' => '']))
            ->assertSessionHasErrors(['tone', 'link', 'title_en']);
    }

    public function test_faqs_can_be_edited_and_hidden(): void
    {
        $this->actingAs($this->admin, 'admin');
        $faq = Faq::query()->first();
        $this->put("/admin/faqs/{$faq->id}", ['question_gu' => 'પ્રશ્ન?', 'question_en' => 'Do you ship to Vapi?', 'answer_gu' => 'ના', 'answer_en' => 'Not yet.', 'sort_order' => 1, 'is_active' => 1])
            ->assertRedirect('/admin/faqs');
        $this->get('/contact')->assertSee('પ્રશ્ન?');

        $this->put("/admin/faqs/{$faq->id}", ['question_gu' => 'પ્રશ્ન?', 'question_en' => 'x', 'answer_gu' => 'ના', 'answer_en' => 'y', 'sort_order' => 1, 'is_active' => 0]);
        $this->get('/contact')->assertDontSee('પ્રશ્ન?');
    }

    public function test_website_text_overrides_the_wording_and_empty_restores_it(): void
    {
        $this->actingAs($this->admin, 'admin');
        $this->put('/admin/website-text', ['texts' => ['top~delivery' => ['gu' => 'આજે જ ડિલિવરી', 'en' => '', 'hi' => '']]])
            ->assertRedirect('/admin/website-text')->assertSessionHasNoErrors();
        $this->assertSame('આજે જ ડિલિવરી', SiteText::query()->where('key', 'top.delivery')->value('gu'));
        $this->get('/')->assertSee('આજે જ ડિલિવરી');

        $this->put('/admin/website-text', ['texts' => ['top~delivery' => ['gu' => '', 'en' => '', 'hi' => '']]]);
        $this->assertSame(0, SiteText::query()->count());
        $this->get('/')->assertDontSee('આજે જ ડિલિવરી');

        $this->put('/admin/website-text', ['texts' => ['top~delivery' => ['gu' => str_repeat('a', 501)]]])->assertSessionHasErrors('texts.top~delivery.gu');
    }

    public function test_an_admin_changes_their_details_and_password(): void
    {
        $this->actingAs($this->admin, 'admin');
        $this->put('/admin/account', ['name' => 'Ramesh', 'email' => 'ramesh@dwarkesh.test'])->assertSessionHasNoErrors();
        $this->assertSame('Ramesh', $this->admin->fresh()->name);

        $this->put('/admin/account/password', ['current_password' => 'wrong', 'password' => 'newpass12345', 'password_confirmation' => 'newpass12345'])
            ->assertSessionHasErrorsIn('password', 'current_password');
        $this->put('/admin/account/password', ['current_password' => 'secret-pass-123', 'password' => 'newpass12345', 'password_confirmation' => 'newpass12345'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('newpass12345', $this->admin->fresh()->password));
    }

    public function test_guests_cannot_reach_the_new_pages(): void
    {
        foreach (['/admin', '/admin/banners', '/admin/faqs', '/admin/website-text', '/admin/account'] as $url) {
            $this->get($url)->assertRedirect('/admin/login');
        }
    }
}
