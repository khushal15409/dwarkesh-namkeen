<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Services\Catalogue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogueAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->actingAs(Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']), 'admin');
    }

    private function category(array $overrides = []): Category
    {
        return Category::query()->create(array_replace(['slug' => 'sev', 'name_gu' => 'સેવ', 'name_en' => 'Sev', 'sort_order' => 1], $overrides));
    }

    private function productInput(Category $category, array $overrides = []): array
    {
        return array_replace([
            'category_id' => $category->id,
            'name_gu' => 'સુરતી સેવ',
            'name_en' => 'Surti Sev',
            'slug' => 'Surti-Sev',
            'price_per_kg' => '320',
            'mrp_per_kg' => '360',
            'packs' => [
                250 => ['enabled' => '1', 'stock' => '12'],
                500 => ['enabled' => '0'],
                1000 => ['enabled' => '1', 'stock' => '0'],
            ],
            'is_active' => '1',
            'is_offer' => '1',
            'sort_order' => '1',
        ], $overrides);
    }

    public function test_pages_load(): void
    {
        $category = $this->category();
        $product = Product::query()->create($this->productInput($category, ['slug' => 'surti-sev', 'weights' => [250], 'stock' => [250 => 3]]));

        $this->get('/admin/categories')->assertOk()->assertSee('Sev');
        $this->get('/admin/categories/create')->assertOk();
        $this->get("/admin/categories/{$category->id}/edit")->assertOk();
        $this->get('/admin/products?status=low')->assertOk()->assertSee('Surti Sev');
        $this->get('/admin/products/create')->assertOk();
        $this->get("/admin/products/{$product->id}/edit")->assertOk();
    }

    public function test_category_can_be_created_with_image_and_reaches_storefront(): void
    {
        $this->post('/admin/categories', [
            'name_gu' => 'ચકરી', 'name_en' => 'Chakri', 'slug' => 'chakri',
            'description_en' => '{n} – crunchy rice-flour spirals.',
            'image' => UploadedFile::fake()->image('chakri.jpg', 400, 400),
            'sort_order' => '2', 'is_active' => '1',
        ])->assertRedirect('/admin/categories')->assertSessionHasNoErrors();

        $category = Category::query()->where('slug', 'chakri')->firstOrFail();
        Storage::disk('public')->assertExists($category->image);

        app()->setLocale('gu');
        $live = app(Catalogue::class)->categories()->first();
        $this->assertSame('chakri', $live->slug);
        $this->assertSame('ચકરી', $live->name());
        $this->withSession(['locale' => 'en'])->get('/shop/chakri')->assertOk()->assertSee('<h1 class="dn-phead-title">Chakri</h1>', false);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = $this->category();
        $this->post('/admin/products', $this->productInput($category))->assertSessionHasNoErrors();

        $this->delete("/admin/categories/{$category->id}")->assertSessionHas('error');
        $this->assertModelExists($category);
    }

    public function test_product_is_saved_with_only_ticked_packs(): void
    {
        $category = $this->category();

        $this->post('/admin/products', $this->productInput($category))
            ->assertRedirect('/admin/products')->assertSessionHasNoErrors();

        $product = Product::query()->firstOrFail();
        $this->assertSame('surti-sev', $product->slug);
        $this->assertSame([250, 1000], $product->weights);
        $this->assertSame(12, $product->stockFor(250));
        $this->assertSame(0, $product->stockFor(1000));

        $live = app(Catalogue::class)->product('surti-sev');
        $this->assertSame(['sev', 320, true], [$live->category->slug, $live->price_per_kg, $live->is_offer]);
        $this->get('/product/surti-sev')->assertOk()->assertSee('id="pw250"', false)->assertDontSee('id="pw500"', false);
    }

    public function test_product_validation(): void
    {
        $category = $this->category();

        $this->post('/admin/products', $this->productInput($category, [
            'mrp_per_kg' => '300',
            'slug' => 'bad slug!',
            'packs' => [250 => ['enabled' => '1', 'stock' => ''], 500 => ['enabled' => '0'], 1000 => ['enabled' => '0']],
        ]))->assertSessionHasErrors(['mrp_per_kg', 'slug', 'packs.250.stock']);

        $this->post('/admin/products', $this->productInput($category, [
            'packs' => [250 => ['enabled' => '0'], 500 => ['enabled' => '0'], 1000 => ['enabled' => '0']],
        ]))->assertSessionHasErrors('packs');

        $this->assertSame(0, Product::query()->count());
    }

    public function test_hidden_products_and_categories_leave_the_storefront(): void
    {
        $category = $this->category();
        $this->post('/admin/products', $this->productInput($category))->assertSessionHasNoErrors();
        $product = Product::query()->firstOrFail();

        $this->put("/admin/products/{$product->id}", $this->productInput($category, ['slug' => 'surti-sev', 'is_active' => '0']))
            ->assertSessionHasNoErrors();
        $this->assertTrue(app(Catalogue::class)->products()->isEmpty());
        $this->get('/product/surti-sev')->assertNotFound();

        $category->update(['is_active' => false]);
        $this->assertTrue(app(Catalogue::class)->categories()->isEmpty());
    }

    public function test_replacing_and_deleting_a_product_image_cleans_up_files(): void
    {
        $category = $this->category();
        $this->post('/admin/products', $this->productInput($category, ['image' => UploadedFile::fake()->image('a.jpg', 300, 300)]));
        $product = Product::query()->firstOrFail();
        $first = $product->image;

        $this->put("/admin/products/{$product->id}", $this->productInput($category, ['slug' => 'surti-sev', 'image' => UploadedFile::fake()->image('b.jpg', 300, 300)]))
            ->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($first);
        $second = $product->fresh()->image;
        Storage::disk('public')->assertExists($second);

        $this->delete("/admin/products/{$product->id}");
        Storage::disk('public')->assertMissing($second);
        $this->assertModelMissing($product);
    }
}
