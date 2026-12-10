<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHomeSectionsRequest;
use App\Models\HomeSectionItem;
use App\Models\Product;
use App\Services\Catalogue;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class HomeSectionController extends Controller
{
    public function edit(): View
    {
        $products = Product::query()->with('category:id,name_en')->ordered()
            ->get(['id', 'category_id', 'slug', 'name_gu', 'name_en', 'image', 'is_active']);

        $picked = HomeSectionItem::query()->orderBy('position')->get(['section', 'product_id'])
            ->groupBy('section')
            ->map(fn ($items) => $items->pluck('product_id')->all());

        return view('admin.home-sections.edit', compact('products', 'picked'));
    }

    public function update(UpdateHomeSectionsRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            HomeSectionItem::query()->delete();
            $now = now();
            $rows = [];
            foreach ($request->sections() as $section => $ids) {
                foreach ($ids as $position => $id) {
                    $rows[] = ['section' => $section, 'product_id' => $id, 'position' => $position, 'created_at' => $now, 'updated_at' => $now];
                }
            }
            HomeSectionItem::query()->insert($rows);
        });

        Catalogue::flush(); // bulk delete/insert skips model events

        return redirect()->route('admin.home-sections.edit')->with('status', 'Home page sections saved.');
    }
}
