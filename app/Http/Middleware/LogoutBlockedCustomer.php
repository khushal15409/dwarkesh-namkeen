<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Ends the session of a customer the admin has blocked since they logged in. */
class LogoutBlockedCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('web')->user()?->isBlocked()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('account')->withErrors(['email' => __('dn.acc.blocked')], 'login');
        }

        return $next($request);
    }
}
