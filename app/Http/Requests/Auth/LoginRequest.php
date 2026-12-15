<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Customer login with email or mobile number: five tries per login and IP a minute; blocked customers are turned away. */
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
            'email' => ['required', 'string', 'max:150', function (string $attr, mixed $value, \Closure $fail) {
                if (! filter_var($value, FILTER_VALIDATE_EMAIL) && ! $this->phone()) {
                    $fail(__('dn.acc.err.login'));
                }
            }],
            'password' => ['required', 'string', 'max:200'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return ['email.*' => __('dn.acc.err.login'), 'password.*' => __('dn.acc.failed')];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();
        $user = $this->matchingUser();
        if (! $user) {
            RateLimiter::hit($this->throttleKey());
            $this->fail(__('dn.acc.failed'));
        }
        if ($user->isBlocked()) {
            $this->fail(__('dn.acc.blocked'));
        }

        RateLimiter::clear($this->throttleKey());
        Auth::guard('web')->login($user, $this->boolean('remember'));
    }

    /** The account whose email, or mobile number, and password match. */
    private function matchingUser(): ?User
    {
        $password = $this->string('password')->toString();
        $candidates = $this->phone()
            ? User::query()->where('phone', $this->phone())->limit(5)->get()
            : User::query()->where('email', Str::lower($this->string('email')))->limit(1)->get();

        return $candidates->first(fn (User $user) => Hash::check($password, $user->password));
    }

    /** A 10-digit Indian mobile number typed in the login field (spaces and +91 allowed), else null. */
    private function phone(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->input('email'));
        $digits = strlen($digits) === 12 && str_starts_with($digits, '91') ? substr($digits, 2) : $digits;

        return str_contains((string) $this->input('email'), '@') || ! preg_match('/^[6-9]\d{9}$/', $digits) ? null : $digits;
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
