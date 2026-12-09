<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Services\UploadedImages;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    public function __construct(private UploadedImages $images) {}

    public function index(): View
    {
        $categories = Category::query()->withCount('products')->ordered()->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        $category = new Category(['is_active' => true, 'sort_order' => (int) Category::query()->max('sort_order') + 1]);

        return view('admin.categories.form', compact('category'));
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = new Category($request->fields());
        $this->saveWithImage($category, $request);

        return redirect()->route('admin.categories.index')->with('status', "“{$category->name_en}” was added.");
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->fill($request->fields());
        $this->saveWithImage($category, $request);

        return redirect()->route('admin.categories.index')->with('status', "“{$category->name_en}” was updated.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', "“{$category->name_en}” still has products. Move or delete them first, or hide the category instead.");
        }

        $category->delete();
        $this->images->delete($category->image);

        return redirect()->route('admin.categories.index')->with('status', "“{$category->name_en}” was deleted.");
    }

    private function saveWithImage(Category $category, CategoryRequest $request): void
    {
        $old = $category->getOriginal('image');
        $category->image = $this->images->resolve($old, $request->file('image'), $request->boolean('remove_image'), 'categories');

        try {
            $category->save();
        } catch (\Throwable $e) {
            $this->images->discardReplaced($category->image, $old); // drop the new upload, keep the old file
            throw $e;
        }

        $this->images->discardReplaced($old, $category->image);
    }
}
