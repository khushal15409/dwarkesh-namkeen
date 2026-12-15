<?php

namespace App\Http\Requests;

use App\Services\StoreSettings;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The checkout form: delivery details only. The packs come from the server-side cart
 * and every price from the catalogue, so nothing priced is read from the browser.
 */
class PlaceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => preg_replace('/\D/', '', (string) $this->input('phone')),
            'pincode' => preg_replace('/\D/', '', (string) $this->input('pincode')),
            'pay' => $this->input('pay', 'cod'),
        ]);
    }

    public function rules(): array
    {
        return [
            'key' => ['required', 'string', 'regex:/^[A-Za-z0-9-]{16,64}$/'],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['required', 'string', 'min:6', 'max:500'],
            'pincode' => ['required', 'digits:6'],
            'notes' => ['nullable', 'string', 'max:500'],
            'pay' => ['required', Rule::in(app(StoreSettings::class)->paymentMethods())],
        ];
    }

    public function messages(): array
    {
        return [
            'key.*' => __('dn.co.err.expired'),
            'name.*' => __('dn.co.err.name'),
            'phone.*' => __('dn.co.err.phone'),
            'email.*' => __('dn.co.err.email'),
            'address.*' => __('dn.co.err.addr'),
            'pincode.*' => __('dn.pin.invalid'),
            'notes.*' => __('dn.co.err.form'),
            'pay.*' => __('dn.co.err.pay'),
        ];
    }
}
