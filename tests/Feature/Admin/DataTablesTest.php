<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataTablesTest extends TestCase
{
    use RefreshDatabase;

    private Category $sev;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(Admin::query()->create(['name' => 'Owner', 'email' => 'owner@dwarkesh.test', 'password' => 'secret-pass-123']), 'admin');
        $this->sev = Category::query()->create(['slug' => 'sev', 'name_gu' => 'સેવ', 'name_en' => 'Sev', 'sort_order' => 1]);
        foreach (['Aloo Sev' => 300, 'Bhavnagari Gathiya' => 500, 'Chakri' => 200] as $name => $price) {
            Product::query()->create([
                'category_id' => $this->sev->id, 'slug' => str($name)->slug(), 'name_gu' => $name, 'name_en' => $name,
                'price_per_kg' => $price, 'mrp_per_kg' => $price, 'weights' => [250], 'stock' => [250 => 5],
            ]);
        }
    }

    private function table(string $url, array $params = [])
    {
        return $this->getJson($url.'?'.http_build_query($params + ['draw' => 3, 'start' => 0, 'length' => 20]), ['X-Requested-With' => 'XMLHttpRequest']);
    }

    public function test_the_page_renders_the_first_rows_into_a_data_table(): void
    {
        $this->get('/admin/products')->assertOk()
            ->assertSee('data-datatable', false)
            ->assertSee('data-source="'.route('admin.products.index').'"', false)
            ->assertSee('data-sort="price"', false)
            ->assertSee('Aloo Sev');
    }

    public function test_the_json_answer_has_counts_and_rendered_rows(): void
    {
        $this->table('/admin/products', ['q' => 'gathiya'])->assertOk()
            ->assertJson(['draw' => 3, 'total' => 3, 'filtered' => 1])
            ->assertJsonPath('rows', fn (string $rows) => str_contains($rows, 'Bhavnagari Gathiya') && ! str_contains($rows, 'Chakri'));
    }

    public function test_sorting_paging_and_the_page_size_cap(): void
    {
        $rows = $this->table('/admin/products', ['sort' => 'price', 'dir' => 'desc'])->json('rows');
        $this->assertTrue(strpos($rows, 'Bhavnagari') < strpos($rows, 'Aloo') && strpos($rows, 'Aloo') < strpos($rows, 'Chakri'));

        $second = $this->table('/admin/products', ['sort' => 'name', 'dir' => 'asc', 'start' => 1, 'length' => 1])->json('rows');
        $this->assertStringContainsString('Bhavnagari', $second);
        $this->assertStringNotContainsString('Aloo', $second);

        // Unknown sort keys are ignored, and a huge page size is capped.
        $this->table('/admin/products', ['sort' => 'password', 'length' => 100000])->assertOk()->assertJson(['filtered' => 3]);
    }

    public function test_every_list_answers_the_table(): void
    {
        foreach (['/admin/orders', '/admin/customers', '/admin/subscribers', '/admin/blog'] as $url) {
            $this->table($url)->assertOk()->assertJsonStructure(['draw', 'total', 'filtered', 'rows']);
        }
    }

    public function test_forms_show_one_tab_per_language_and_flag_the_failed_one(): void
    {
        $this->get('/admin/categories/create')->assertOk()
            ->assertSee('role="tablist" aria-label="Language"', false)
            ->assertSeeInOrder(['ગુજરાતી', 'English', 'हिन्दी']);

        $this->from('/admin/products/create')->post('/admin/products', ['name_en' => 'Only English'])->assertSessionHasErrors('name_gu');
        $html = $this->get('/admin/products/create')->assertSee('has errors')->getContent();
        $this->assertMatchesRegularExpression('/id="lt-name-tab-gu"[^>]*aria-selected="true"/', $html);
    }
}
