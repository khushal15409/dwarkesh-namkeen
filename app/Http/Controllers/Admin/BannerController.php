<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use App\Services\UploadedImages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function __construct(private UploadedImages $images) {}

    public function index(): View
    {
        return view('admin.banners.index', ['groups' => Banner::query()->ordered()->get()->groupBy('placement')]);
    }

    public function create(Request $request): View
    {
        $placement = array_key_exists($request->query('placement'), Banner::PLACEMENTS) ? $request->query('placement') : 'hero';
        $banner = new Banner(['placement' => $placement, 'tone' => Banner::PLACEMENTS[$placement][1][0], 'is_active' => true,
            'sort_order' => (int) Banner::query()->where('placement', $placement)->max('sort_order') + 1]);

        return view('admin.banners.form', compact('banner'));
    }

    public function store(BannerRequest $request): RedirectResponse
    {
        $banner = new Banner;
        $this->saveWithImage($banner, $request);

        return redirect()->route('admin.banners.index')->with('status', "“{$banner->title_en}” was added.");
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $this->saveWithImage($banner, $request);

        return redirect()->route('admin.banners.index')->with('status', "“{$banner->title_en}” was updated.");
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $banner->delete();
        $this->images->delete($banner->image);

        return back()->with('status', "“{$banner->title_en}” was deleted.");
    }

    private function saveWithImage(Banner $banner, BannerRequest $request): void
    {
        $banner->fill($request->safe()->except(['image', 'remove_image']));
        $old = $banner->getOriginal('image');
        $banner->image = $this->images->resolve($old, $request->file('image'), $request->boolean('remove_image'), 'banners');

        try {
            $banner->save();
        } catch (\Throwable $e) {
            $this->images->discardReplaced($banner->image, $old); // drop the new upload, keep the old file
            throw $e;
        }

        $this->images->discardReplaced($old, $banner->image);
    }
}
