<?php

namespace App\Http\Middleware;

use App\Services\StoreSettings;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** With guest checkout switched off, shoppers log in first and come back to checkout afterwards. */
class RequireCheckoutLogin
{
    public function __construct(private StoreSettings $settings) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->settings->get('guest_checkout') && ! $request->user()) {
            $request->session()->put('url.intended', route('checkout'));

            return redirect()->route('account')->with('toast', __('dn.co.loginfirst'));
        }

        return $next($request);
    }
}
