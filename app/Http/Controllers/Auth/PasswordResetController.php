<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

/** Forgot password: email a reset link, then set a new password from it. */
class PasswordResetController extends Controller
{
    public function request(): View
    {
        return view('pages.auth.forgot-password');
    }

    public function email(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email', 'max:150']], ['email.*' => __('dn.co.err.email')]);
        $status = Password::broker('users')->sendResetLink(['email' => Str::lower($request->input('email'))]);

        // The same answer whether or not an account exists, so the form cannot be used to find accounts.
        return $status === Password::RESET_THROTTLED
            ? back()->withInput()->withErrors(['email' => __('dn.co.err.busy')])
            : back()->with('status', __('dn.acc.reset.sent'));
    }

    public function edit(Request $request, string $token): View
    {
        return view('pages.auth.reset-password', ['token' => $token, 'email' => (string) $request->query('email')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:150'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->max(200)],
        ], ['email.*' => __('dn.co.err.email'), 'password.*' => __('dn.acc.err.password'), 'token.*' => __('dn.acc.reset.invalid')]);

        $status = Password::broker('users')->reset(
            ['email' => Str::lower($request->input('email'))] + $request->only('password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($user));
            },
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('account')->with('toast', __('dn.acc.reset.done'))
            : back()->withInput($request->only('email'))->withErrors(['email' => __('dn.acc.reset.invalid')]);
    }
}
