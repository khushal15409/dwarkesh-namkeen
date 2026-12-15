<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Customer details the admin can add or change. Passwords have their own form. */
class CustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'phone' => preg_replace('/\D/', '', (string) $this->input('phone')) ?: null,
            'pincode' => preg_replace('/\D/', '', (string) $this->input('pincode')) ?: null,
        ]);
    }

    public function rules(): array
    {
        /** @var User|null $customer */
        $customer = $this->route('customer');

        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($customer?->id)],
            'phone' => ['nullable', 'regex:/^[6-9]\d{9}$/', Rule::unique('users', 'phone')->ignore($customer?->id)->whereNull('deleted_at')],
            'address' => ['nullable', 'string', 'min:6', 'max:500'],
            'pincode' => ['nullable', 'digits:6'],
            'send_invite' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Another customer already uses this email.',
            'phone.regex' => 'Enter a 10-digit Indian mobile number.',
            'phone.unique' => 'Another customer already uses this mobile number.',
        ];
    }

    /** @return array<string, mixed> */
    public function details(): array
    {
        return $this->safe()->except('send_invite');
    }
}
