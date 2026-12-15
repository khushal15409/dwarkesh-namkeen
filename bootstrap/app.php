<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Admin pages and the storefront each have their own login.
        $isAdmin = fn (Request $request) => $request->is('admin', 'admin/*');
        $middleware->redirectGuestsTo(fn (Request $request) => $isAdmin($request) ? route('admin.login') : route('account'));
        $middleware->validateCsrfTokens(except: ['webhooks/razorpay']);
        $middleware->redirectUsersTo(fn (Request $request) => $isAdmin($request) ? route('admin.home') : route('account'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
