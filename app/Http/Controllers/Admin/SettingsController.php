<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Services\Payments\Razorpay;
use App\Services\StoreSettings;
use App\Services\UploadedImages;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SettingsController extends Controller
{
    /** Branding images kept in settings, uploaded to storage/app/public/branding. */
    private const IMAGES = ['logo', 'favicon', 'og_image'];

    public function __construct(private StoreSettings $settings) {}

    public function edit(): View
    {
        return view('admin.settings.edit', ['s' => $this->settings->all(), 'razorpayReady' => Razorpay::configured()]);
    }

    public function update(UpdateSettingsRequest $request, UploadedImages $images): RedirectResponse
    {
        $old = $this->settings->all();
        $values = $request->settings();
        foreach (self::IMAGES as $key) {
            $values[$key] = (string) $images->resolve($old[$key] ?: null, $request->file($key), $request->boolean('remove_'.$key), 'branding');
        }

        $this->settings->save($values);
        foreach (self::IMAGES as $key) {
            $images->discardReplaced($old[$key] ?: null, $values[$key] ?: null);
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Store settings saved. The website shows them right away.');
    }
}
