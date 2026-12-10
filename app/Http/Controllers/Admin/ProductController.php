<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\UploadedImages;
use App\Support\DataTable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private UploadedImages $images) {}

    /** Sortable columns of the products table. */
    private const SORTS = ['name' => 'name_en', 'price' => 'price_per_kg', 'status' => 'is_active'];

    public function index(Request $request): View|JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:live,hidden,offer,low'],
        ]);

        $products = Product::query()
            ->with('category:id,name_en')
            ->when($filters['q'] ?? null, fn (Builder $q, string $term) => $q->where(fn (Builder $w) => $w
                ->where('name_en', 'like', "%$term%")
                ->orWhere('name_gu', 'like', "%$term%")
                ->orWhere('name_hi', 'like', "%$term%")
                ->orWhere('slug', 'like', "%$term%")))
            ->when($filters['category'] ?? null, fn (Builder $q, int $id) => $q->where('category_id', $id))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => match ($status) {
                'live' => $q->where('is_active', true),
                'hidden' => $q->where('is_active', false),
                'offer' => $q->where('is_offer', true),
                'low' => $q->whereIn('id', $this->lowStockIds()),
            })
            ->ordered();
        $sorts = self::SORTS + ['category' => fn (Builder $q, string $dir) => $q->orderBy(
            Category::query()->select('name_en')->whereColumn('categories.id', 'products.category_id'), $dir)];
        $total = Product::query()->count();

        if (DataTable::requested($request)) {
            return DataTable::respond($request, $products, $sorts, 'admin.products.rows', 'products', $total);
        }

        return view('admin.products.index', [
            'products' => DataTable::sort($request, $products, $sorts)->paginate(config('admin.per_page'))->withQueryString(),
            'categories' => Category::query()->ordered()->get(['id', 'name_en']),
            'filters' => $filters,
            'total' => $total,
        ]);
    }

    public function create(Request $request): View
    {
        $product = new Product([
            'category_id' => $request->integer('category') ?: null,
            'weights' => Product::WEIGHTS,
            'stock' => [],
            'is_active' => true,
            'sort_order' => (int) Product::query()->max('sort_order') + 1,
        ]);

        return $this->form($product);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = new Product($request->fields());
        $this->saveWithImage($product, $request);

        return redirect()->route('admin.products.index')->with('status', "“{$product->name_en}” was added.");
    }

    public function edit(Product $product): View
    {
        return $this->form($product);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->fill($request->fields());
        $this->saveWithImage($product, $request);

        return redirect()->route('admin.products.index')->with('status', "“{$product->name_en}” was updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        $this->images->delete($product->image);

        return back()->with('status', "“{$product->name_en}” was deleted.");
    }

    private function form(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->ordered()->get(['id', 'name_en', 'name_gu', 'is_active']),
        ]);
    }

    /** Products with at least one pack at or below the low-stock mark (stock is JSON, so checked in PHP). */
    private function lowStockIds(): array
    {
        return Product::query()->get(['id', 'weights', 'stock'])
            ->filter(fn (Product $p) => collect($p->weights)->contains(fn ($w) => $p->stockFor($w) <= Product::LOW_STOCK))
            ->pluck('id')
            ->all();
    }

    private function saveWithImage(Product $product, ProductRequest $request): void
    {
        $old = $product->getOriginal('image');
        $product->image = $this->images->resolve($old, $request->file('image'), $request->boolean('remove_image'), 'products');

        try {
            $product->save();
        } catch (\Throwable $e) {
            $this->images->discardReplaced($product->image, $old); // drop the new upload, keep the old file
            throw $e;
        }

        $this->images->discardReplaced($old, $product->image);
    }
}
