<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Customer login: five tries per email and IP a minute; blocked customers are turned away. */
class LoginRequest extends FormRequest
{
    protected $errorBag = 'login';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:150'],
            'password' => ['required', 'string', 'max:200'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return ['email.*' => __('dn.co.err.email'), 'password.*' => __('dn.acc.failed')];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();
        $guard = Auth::guard('web');

        if (! $guard->validate(['email' => Str::lower($this->string('email')), 'password' => $this->string('password')->toString()])) {
            RateLimiter::hit($this->throttleKey());
            $this->fail(__('dn.acc.failed'));
        }
        /** @var User $user */
        $user = $guard->getLastAttempted();
        if ($user->isBlocked()) {
            $this->fail(__('dn.acc.blocked'));
        }

        RateLimiter::clear($this->throttleKey());
        $guard->login($user, $this->boolean('remember'));
    }

    private function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }
        event(new Lockout($this));
        $this->fail(__('dn.acc.throttle', ['seconds' => RateLimiter::availableIn($this->throttleKey())]));
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['email' => $message])->errorBag($this->errorBag);
    }

    private function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
