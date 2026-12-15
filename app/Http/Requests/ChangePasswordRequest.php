<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/** A signed-in customer changing their password: the current one must match. */
class ChangePasswordRequest extends FormRequest
{
    protected $errorBag = 'password';

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password:web'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(8)->max(200)],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.*' => __('dn.acc.err.current'),
            'password.different' => __('dn.acc.err.same'),
            'password.*' => __('dn.acc.err.password'),
        ];
    }
}
