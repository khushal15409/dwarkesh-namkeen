<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Category;
use App\Models\HomeSectionItem;
use App\Models\Product;
use App\Services\Catalogue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeSectionsTest extends TestCase
{
    use RefreshDatabase;

    /** @var list<Product> */
    private array $products;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']), 'admin');

        $category = Category::query()->create(['slug' => 'sev', 'name_gu' => 'સેવ', 'name_en' => 'Sev']);
        foreach (['a', 'b', 'c'] as $i => $slug) {
            $this->products[] = Product::query()->create([
                'category_id' => $category->id, 'slug' => $slug, 'name_gu' => $slug, 'name_en' => strtoupper($slug),
                'price_per_kg' => 300, 'mrp_per_kg' => 300, 'weights' => [250], 'stock' => [250 => 5], 'sort_order' => $i,
            ]);
        }
    }

    public function test_page_shows_current_picks(): void
    {
        HomeSectionItem::query()->create(['section' => 'best', 'product_id' => $this->products[1]->id, 'position' => 0]);

        $this->get('/admin/home-sections')->assertOk()->assertSee('Best sellers')->assertSee('Fresh arrivals');
    }

    public function test_saving_sets_order_clears_missing_sections_and_skips_hidden_products(): void
    {
        [$a, $b, $c] = $this->products;
        HomeSectionItem::query()->create(['section' => 'fresh', 'product_id' => $a->id, 'position' => 0]);

        $this->put('/admin/home-sections', ['sections' => ['best' => [$c->id, $a->id, $b->id], 'featured' => [$b->id]]])
            ->assertRedirect('/admin/home-sections')->assertSessionHasNoErrors();

        $b->update(['is_active' => false]);

        $this->assertSame(
            ['best' => ['c', 'a'], 'featured' => [], 'popular' => [], 'fresh' => []],
            app(Catalogue::class)->sections(),
        );
    }

    public function test_invalid_picks_are_rejected(): void
    {
        [$a] = $this->products;

        $this->put('/admin/home-sections', ['sections' => ['best' => [$a->id, $a->id], 'nope' => [$a->id]]])
            ->assertSessionHasErrors(['sections', 'sections.best.0']);

        $this->put('/admin/home-sections', ['sections' => ['best' => array_fill(0, HomeSectionItem::MAX_PER_SECTION + 1, $a->id)]])
            ->assertSessionHasErrors('sections.best');

        $this->put('/admin/home-sections', ['sections' => ['best' => [99999]]])->assertSessionHasErrors('sections.best.0');
    }

    public function test_deleting_a_product_removes_it_from_sections(): void
    {
        [$a] = $this->products;
        HomeSectionItem::query()->create(['section' => 'best', 'product_id' => $a->id, 'position' => 0]);

        $this->delete("/admin/products/{$a->id}");

        $this->assertSame(0, HomeSectionItem::query()->count());
    }
}
