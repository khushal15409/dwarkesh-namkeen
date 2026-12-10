<?php

namespace App\Http\Controllers;

use App\Support\Locale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Language switch: remembers the choice in the session and a year-long cookie, then goes back. */
class LocaleController extends Controller
{
    public function update(Request $request, string $locale): RedirectResponse
    {
        abort_unless(Locale::isSupported($locale), 404);
        $request->session()->put(Locale::SESSION_KEY, $locale);

        return redirect()->back(fallback: route('home'))->withCookie(cookie()->forever(Locale::COOKIE, $locale));
    }
}
