<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** The customer's own name, phone and saved delivery address. */
class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => preg_replace('/\D/', '', (string) $this->input('phone')),
            'pincode' => preg_replace('/\D/', '', (string) $this->input('pincode')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/', Rule::unique('users', 'phone')->ignore($this->user()?->id)->whereNull('deleted_at')],
            'address' => ['nullable', 'string', 'min:6', 'max:500'],
            'pincode' => ['nullable', 'digits:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.*' => __('dn.co.err.name'),
            'phone.unique' => __('dn.acc.err.phone'),
            'phone.*' => __('dn.co.err.phone'),
            'address.*' => __('dn.co.err.addr'),
            'pincode.*' => __('dn.pin.invalid'),
        ];
    }
}
