<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/** The About page and the four policies. They are fixed: edit only, no create or delete. */
class PageController extends Controller
{
    public function index(): View
    {
        $order = array_flip(array_keys(Page::PAGES));
        $pages = Page::query()->whereIn('slug', array_keys(Page::PAGES))->get()->sortBy(fn (Page $p) => $order[$p->slug])->values();

        return view('admin.pages.index', compact('pages'));
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $page->fill($request->fields());
        $page->touch(); // also saves; the date moves even when the text is unchanged

        return redirect()->route('admin.pages.index')->with('status', "“{$page->title_en}” was updated.");
    }
}
