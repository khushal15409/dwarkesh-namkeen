<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\StoreSettings;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function store(RegisterRequest $request, StoreSettings $settings): RedirectResponse
    {
        if (! $settings->get('registration_open')) {
            return redirect()->route('account')->withErrors(['email' => __('dn.acc.closed')], 'register');
        }
        $user = User::query()->create($request->validated());
        event(new Registered($user));

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('account'))->with('toast', __('dn.acc.welcome'));
    }
}
