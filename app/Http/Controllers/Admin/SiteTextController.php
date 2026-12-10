<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteTexts;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteTextController extends Controller
{
    public function __construct(private SiteTexts $texts) {}

    public function edit(): View
    {
        $defaults = collect(['gu', 'en', 'hi'])->mapWithKeys(fn ($lang) => [$lang => require lang_path("$lang/dn.php")])->all();

        return view('admin.site-texts.edit', ['groups' => config('site-texts'), 'defaults' => $defaults, 'saved' => $this->texts->all()]);
    }

    public function update(Request $request): RedirectResponse
    {
        // Keys hold dots (top.min), which validation would read as nesting, so the form sends them with ~ instead.
        $fields = collect(config('site-texts'))->flatMap(fn ($group) => array_keys($group[2]))
            ->mapWithKeys(fn ($key) => [str_replace('.', '~', $key) => $key]);
        $rules = ['texts' => ['required', 'array']];
        foreach ($fields->keys() as $field) {
            foreach (['gu', 'en', 'hi'] as $lang) {
                $rules["texts.$field.$lang"] = ['nullable', 'string', 'max:500'];
            }
        }
        $input = $request->validate($rules)['texts'];

        $this->texts->save($fields->mapWithKeys(fn ($key, $field) => [$key => [
            'gu' => $input[$field]['gu'] ?? null, 'en' => $input[$field]['en'] ?? null, 'hi' => $input[$field]['hi'] ?? null,
        ]])->all());

        return redirect()->route('admin.site-texts.edit')->with('status', 'Website text saved.');
    }
}
