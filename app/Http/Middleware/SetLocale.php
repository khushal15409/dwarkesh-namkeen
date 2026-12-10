<?php

namespace App\Http\Middleware;

use App\Support\Locale;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Applies the storefront language: session first, then the long-lived cookie, else Gujarati. */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $lang = $request->session()->get(Locale::SESSION_KEY) ?? $request->cookie(Locale::COOKIE);

        app()->setLocale(Locale::isSupported($lang) ? $lang : Locale::DEFAULT);

        return $next($request);
    }
}
