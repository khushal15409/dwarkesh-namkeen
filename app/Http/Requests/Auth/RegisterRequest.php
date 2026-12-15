<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    protected $errorBag = 'register';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => Str::lower(trim((string) $this->input('email'))),
            'phone' => preg_replace('/\D/', '', (string) $this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/', Rule::unique('users', 'phone')->whereNull('deleted_at')],
            'password' => ['required', 'confirmed', Password::min(8)->max(200)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.*' => __('dn.co.err.name'),
            'email.unique' => __('dn.acc.err.email'),
            'email.*' => __('dn.co.err.email'),
            'phone.unique' => __('dn.acc.err.phone'),
            'phone.*' => __('dn.co.err.phone'),
            'password.*' => __('dn.acc.err.password'),
        ];
    }
}
