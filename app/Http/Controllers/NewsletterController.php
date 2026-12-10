<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Newsletter sign-up from the home page box or the footer (`from` says which, to show the reply there). */
class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('newsletter', [
            'email' => ['required', 'email', 'max:150'],
            'name' => ['nullable', 'string', 'max:80'],
            'from' => ['required', 'in:home,footer'],
        ], ['email.*' => __('dn.nl.err')]);

        NewsletterSubscriber::query()->updateOrCreate(
            ['email' => Str::lower($data['email'])],
            array_filter(['name' => $data['name'] ?? null]) + ['locale' => app()->getLocale()],
        );

        return back()->with('newsletter', $data['from']);
    }
}
