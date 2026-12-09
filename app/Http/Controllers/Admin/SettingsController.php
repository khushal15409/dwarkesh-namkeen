<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Services\StoreSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SettingsController extends Controller
{
    public function __construct(private StoreSettings $settings) {}

    public function edit(): View
    {
        return view('admin.settings.edit', ['s' => $this->settings->all()]);
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $this->settings->save($request->settings());

        return redirect()->route('admin.settings.edit')->with('status', 'Store settings saved. The website shows them right away.');
    }
}
