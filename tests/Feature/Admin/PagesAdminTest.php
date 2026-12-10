<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Page;
use Database\Seeders\PageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PageSeeder::class);
    }

    private function signIn(): void
    {
        $this->actingAs(Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']), 'admin');
    }

    /** The current form values of a policy, as the edit page would post them. */
    private function policyInput(Page $page, array $overrides = []): array
    {
        $input = [];
        foreach (Page::LANGS as $lang) {
            $input['title_'.$lang] = $page->{'title_'.$lang};
            $input['note_'.$lang] = $page->contentFor($lang)['note'];
            $input['points_'.$lang] = implode("\n", $page->contentFor($lang)['points']);
        }

        return array_replace($input, $overrides);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin/pages')->assertRedirect('/admin/login');
        $this->put('/admin/pages/privacy', [])->assertRedirect('/admin/login');
    }

    public function test_seeder_loads_the_five_fixed_pages_with_todays_text(): void
    {
        $this->assertSame(['about', 'privacy', 'refund', 'shipping', 'terms'], Page::query()->orderBy('slug')->pluck('slug')->all());

        $about = Page::query()->where('slug', 'about')->first();
        $this->assertSame('About Us', $about->title_en);
        $this->assertCount(4, $about->content_gu['values']);
        $this->assertStringContainsString('₹{min}', $about->content_en['body']);

        $terms = Page::query()->where('slug', 'terms')->first();
        $this->assertSame('Terms & Conditions', $terms->title_en);
        $this->assertCount(5, $terms->content_hi['points']);

        $this->seed(PageSeeder::class); // re-running keeps rows and edits
        $this->assertSame(5, Page::query()->count());
    }

    public function test_list_and_edit_pages_load(): void
    {
        $this->signIn();

        $this->get('/admin/pages')->assertOk()
            ->assertSee('Return &amp; Refund Policy', false)
            ->assertSee('/privacy-policy')
            ->assertDontSee('New page');
        $this->get('/admin/pages/about/edit')->assertOk()->assertSee('Highlight 4')->assertSee('Authentic taste');
        $this->get('/admin/pages/shipping/edit')->assertOk()->assertSee('Points, one per line');
        $this->get('/admin/pages/missing/edit')->assertNotFound();
    }

    public function test_updating_a_policy_saves_points_and_refreshes_the_storefront(): void
    {
        $this->signIn();
        $page = Page::query()->where('slug', 'privacy')->first();
        $this->withSession(['locale' => 'en'])->get('/privacy-policy')->assertSee('Your information is not sold to third parties.'); // warms the cache

        $this->put('/admin/pages/privacy', $this->policyInput($page, [
            'title_en' => 'Privacy notice',
            'note_en' => '',
            'points_en' => "We keep your number safe.\r\n\r\n  We never share it.  \n",
            'title_hi' => '',
        ]))->assertRedirect('/admin/pages')->assertSessionHasNoErrors();

        $page->refresh();
        $this->assertSame('Privacy notice', $page->title_en);
        $this->assertSame(['We keep your number safe.', 'We never share it.'], $page->content_en['points']);
        $this->assertSame('', $page->content_en['note']);
        $this->assertNull($page->title_hi);

        $this->withSession(['locale' => 'gu'])->get('/privacy-policy')->assertOk()->assertSee($page->title_gu);
        $this->withSession(['locale' => 'en'])->get('/privacy-policy')->assertOk()
            ->assertSee('<h2 class="dn-panel-title">Privacy notice</h2>', false)
            ->assertSeeInOrder(['We keep your number safe.', 'We never share it.'])
            ->assertDontSee('Your information is not sold to third parties.');
        // No Hindi title: the English one is shown.
        $this->withSession(['locale' => 'hi'])->get('/privacy-policy')->assertSee('<h2 class="dn-panel-title">Privacy notice</h2>', false);
    }

    public function test_updating_about_saves_every_field(): void
    {
        $this->signIn();
        $page = Page::query()->where('slug', 'about')->first();
        $input = [];
        foreach (Page::LANGS as $lang) {
            $c = $page->contentFor($lang);
            $input += [
                'title_'.$lang => $page->{'title_'.$lang}, 'lead_'.$lang => $c['lead'], 'intro_'.$lang => $c['intro'],
                'body_'.$lang => $c['body'], 'note_'.$lang => $c['note'], 'values_'.$lang => $c['values'],
            ];
        }
        $input['lead_en'] = 'Fresh from Surat since 1990.';
        $input['values_en'][3] = 'Home delivery';

        $this->put('/admin/pages/about', $input)->assertRedirect('/admin/pages')->assertSessionHasNoErrors();

        $this->assertSame('Fresh from Surat since 1990.', $page->refresh()->content_en['lead']);
        $this->withSession(['locale' => 'en'])->get('/about')->assertSee('Fresh from Surat since 1990.')->assertSee('Home delivery');
    }

    public function test_invalid_input_is_rejected_and_nothing_is_saved(): void
    {
        $this->signIn();
        $page = Page::query()->where('slug', 'terms')->first();

        $this->from('/admin/pages/terms/edit')->put('/admin/pages/terms', $this->policyInput($page, [
            'title_en' => '',
            'points_gu' => "  \n ",
            'points_en' => 'One | two',
            'title_hi' => str_repeat('x', 121),
        ]))->assertRedirect('/admin/pages/terms/edit')
            ->assertSessionHasErrors(['title_en', 'points_gu', 'points_en', 'title_hi']);

        $this->put('/admin/pages/about', ['title_gu' => 'x', 'title_en' => 'x', 'values_en' => ['a', '', 'c', 'd']])
            ->assertSessionHasErrors(['lead_gu', 'intro_en', 'body_en', 'values_en.1']);

        $this->assertSame('Terms & Conditions', $page->refresh()->title_en);
    }

    public function test_storefront_output_is_escaped_html(): void
    {
        $this->signIn();
        $page = Page::query()->where('slug', 'refund')->first();

        $this->put('/admin/pages/refund', $this->policyInput($page, ['points_en' => '<script>alert(1)</script>']))->assertSessionHasNoErrors();

        $this->withSession(['locale' => 'en'])->get('/refund-policy')->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}
