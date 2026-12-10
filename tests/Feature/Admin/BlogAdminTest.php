<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\BlogPost;
use App\Services\Blog;
use Database\Seeders\BlogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->actingAs(Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']), 'admin');
    }

    private function input(array $overrides = []): array
    {
        return array_replace([
            'slug' => 'Surti-Sev',
            'title_gu' => 'સુરતી સેવની ખાસિયત', 'title_en' => 'What makes Surti Sev special', 'title_hi' => '',
            'excerpt_gu' => 'પાતળી અને કરકરી.', 'excerpt_en' => 'Thin and crisp.', 'excerpt_hi' => '',
            'body_gu' => "પહેલો ફકરો.\n\nબીજો ફકરો.", 'body_en' => "First paragraph.\r\n\r\nSecond paragraph.\n", 'body_hi' => '',
            'tag_gu' => 'સ્વાદ', 'tag_en' => 'taste', 'tag_hi' => '',
            'published_on' => '2026-11-18',
            'is_published' => '1',
        ], $overrides);
    }

    private function makePost(array $overrides = []): BlogPost
    {
        return BlogPost::query()->create(array_replace($this->input(['slug' => 'surti-sev']), $overrides));
    }

    public function test_list_with_search_filter_and_empty_states(): void
    {
        $this->get('/admin/blog')->assertOk()->assertSee('No posts yet');

        $this->makePost();
        $this->makePost(['slug' => 'draft-post', 'title_en' => 'Festival draft', 'is_published' => false]);

        $this->get('/admin/blog')->assertOk()->assertSee('What makes Surti Sev special')->assertSee('Festival draft');
        $this->get('/admin/blog?status=draft')->assertOk()->assertSee('Festival draft')->assertDontSee('What makes Surti Sev special');
        $this->get('/admin/blog?status=published')->assertOk()->assertDontSee('Festival draft');
        $this->get('/admin/blog?q=festival')->assertOk()->assertSee('Festival draft')->assertDontSee('What makes Surti Sev special');
        $this->get('/admin/blog?q=nothing-like-this')->assertOk()->assertSee('Nothing matches');
        $this->get('/admin/blog?status=bogus')->assertSessionHasErrors('status');
        $this->get('/admin/blog/create')->assertOk();
        $this->get('/admin/blog/'.BlogPost::query()->first()->id.'/edit')->assertOk();
    }

    public function test_post_can_be_created_with_cover_and_reaches_storefront(): void
    {
        $this->post('/admin/blog', $this->input(['image' => UploadedFile::fake()->image('cover.jpg', 660, 400)]))
            ->assertRedirect('/admin/blog')->assertSessionHasNoErrors();

        $post = BlogPost::query()->where('slug', 'surti-sev')->firstOrFail();
        Storage::disk('public')->assertExists($post->image);

        app()->setLocale('gu');
        $live = app(Blog::class)->find('surti-sev');
        $this->assertSame(asset('storage/'.$post->image), $live->imageUrl());
        $this->assertSame(['પહેલો ફકરો.', 'બીજો ફકરો.'], $live->paragraphs());
        app()->setLocale('en');
        $this->assertSame(['First paragraph.', 'Second paragraph.'], $live->paragraphs());
        app()->setLocale('hi');
        $this->assertSame('taste', $live->tr('tag')); // no Hindi text: English is shown

        $this->withSession(['locale' => 'en'])->get('/blog/surti-sev')->assertOk()
            ->assertSee('<p>First paragraph.</p>', false)->assertSee('taste');
    }

    public function test_update_replaces_cover_and_refreshes_storefront(): void
    {
        $post = $this->makePost(['image' => UploadedFile::fake()->image('old.jpg', 660, 400)->store('blog', 'public')]);
        $old = $post->image;
        app(Blog::class)->posts(); // warm the cache

        $this->put("/admin/blog/{$post->id}", $this->input([
            'slug' => 'surti-sev', 'title_en' => 'Surti Sev, explained',
            'image' => UploadedFile::fake()->image('new.jpg', 660, 400),
        ]))->assertRedirect('/admin/blog')->assertSessionHasNoErrors();

        $post->refresh();
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($post->image);
        $this->assertSame('Surti Sev, explained', app(Blog::class)->find('surti-sev')->title_en);
    }

    public function test_validation(): void
    {
        $this->makePost();

        $this->from('/admin/blog/create')->post('/admin/blog', $this->input([
            'slug' => 'surti-sev', 'title_gu' => '', 'body_en' => '', 'tag_en' => '', 'published_on' => '18/11/2026',
            'image' => UploadedFile::fake()->image('tiny.jpg', 50, 50),
        ]))->assertRedirect('/admin/blog/create')
            ->assertSessionHasErrors(['slug', 'title_gu', 'body_en', 'tag_en', 'published_on', 'image']);

        $this->post('/admin/blog', $this->input(['slug' => 'Bad Slug!']))->assertSessionHasErrors('slug');
        $this->assertSame(1, BlogPost::query()->count());
    }

    public function test_delete_removes_post_and_cover(): void
    {
        $post = $this->makePost(['image' => UploadedFile::fake()->image('c.jpg', 660, 400)->store('blog', 'public')]);

        $this->delete("/admin/blog/{$post->id}")->assertRedirect()->assertSessionHas('status');

        $this->assertModelMissing($post);
        Storage::disk('public')->assertMissing($post->image);
        $this->assertTrue(app(Blog::class)->posts()->isEmpty());
    }

    public function test_storefront_shows_published_posts_newest_first_and_hides_drafts(): void
    {
        $this->makePost(['slug' => 'older', 'published_on' => '2026-11-01']);
        $this->makePost(['slug' => 'newer', 'published_on' => '2026-12-01']);
        $this->makePost(['slug' => 'secret-draft', 'published_on' => '2026-12-05', 'is_published' => false]);

        $this->assertSame(['newer', 'older'], app(Blog::class)->posts()->pluck('slug')->all());

        $this->get('/blog')->assertOk()
            ->assertSeeInOrder(['blog/newer', 'blog/older'], false)
            ->assertDontSee('secret-draft', false);
        $this->get('/blog/secret-draft')->assertNotFound();
    }

    public function test_seeder_loads_the_four_original_posts(): void
    {
        $this->seed(BlogSeeder::class);
        $this->seed(BlogSeeder::class); // re-running adds nothing

        $this->assertSame(4, BlogPost::query()->count());
        $blog = app(Blog::class);
        $this->assertSame(['store-namkeen', 'festival-namkeen', 'surti-sev', 'popular-namkeen'], $blog->posts()->pluck('slug')->all());
        $this->assertSame('Popular namkeen of Gujarat', $blog->find('popular-namkeen')->title_en);
        app()->setLocale('hi');
        $this->assertCount(3, $blog->find('surti-sev')->paragraphs());
        Storage::disk('public')->assertExists('blog/surti-sev.jpg');
    }

    public function test_guests_are_sent_to_login(): void
    {
        auth('admin')->logout();
        $this->get('/admin/blog')->assertRedirect('/admin/login');
    }
}
