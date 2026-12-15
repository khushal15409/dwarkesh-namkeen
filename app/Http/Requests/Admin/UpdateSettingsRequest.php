<?php

namespace App\Http\Requests\Admin;

use App\Services\Payments\Razorpay;
use App\Services\StoreSettings;
use App\Support\Locale;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    /** Normalise free-text inputs before the rules run. */
    protected function prepareForValidation(): void
    {
        $pincodes = preg_split('/[\s,]+/', (string) $this->input('service_pincodes'), -1, PREG_SPLIT_NO_EMPTY);

        $rows = collect((array) $this->input('area_charges'))
            ->filter(fn ($row) => is_array($row) && (filled($row['pincode'] ?? null) || filled($row['charge'] ?? null)))
            ->values()
            ->all();

        $this->merge([
            'whatsapp' => preg_replace('/\D+/', '', (string) $this->input('whatsapp')),
            'pincodes' => array_values(array_unique($pincodes)),
            'area_charges' => $rows,
        ]);
    }

    public function rules(): array
    {
        return [
            'brand' => ['required', 'string', 'max:80'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9 ()-]{7,20}$/'],
            'whatsapp' => ['nullable', 'digits_between:10,15'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:300'],
            'social' => ['array:facebook,instagram,youtube,twitter'],
            'social.*' => ['nullable', 'url:http,https', 'max:255'],

            'min_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'delivery_charge' => ['required', 'integer', 'min:0', 'max:10000'],
            'service_city' => ['required', 'string', 'max:60'],
            'pincodes' => ['required', 'array', 'min:1', 'max:500'],
            'pincodes.*' => ['digits:6'],
            'area_charges' => ['array', 'max:500'],
            'area_charges.*.pincode' => ['required', 'digits:6', 'distinct'],
            'area_charges.*.charge' => ['required', 'integer', 'min:0', 'max:10000'],

            'demo_prices' => ['boolean'],

            'cod_enabled' => ['boolean'],
            'online_enabled' => ['boolean'],
            'registration_open' => ['boolean'],
            'guest_checkout' => ['boolean'],

            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'favicon' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:512', 'dimensions:max_width=1024,max_height=1024'],
            'og_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'remove_logo' => ['boolean'],
            'remove_favicon' => ['boolean'],
            'remove_og_image' => ['boolean'],
            'seo' => ['array:'.implode(',', Locale::LANGS)],
            'seo.*.description' => ['nullable', 'string', 'max:300'],
            'seo.*.keywords' => ['nullable', 'string', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Use digits, spaces, brackets or dashes, e.g. +91 98765 43210.',
            'whatsapp.digits_between' => 'Enter 10–15 digits including the country code, e.g. 919876543210.',
            'pincodes.required' => 'Add at least one pincode you deliver to.',
            'pincodes.*.digits' => '":input" is not a 6-digit pincode.',
            'area_charges.*.pincode.required' => 'Each area charge needs a pincode.',
            'area_charges.*.pincode.digits' => 'Area pincodes must be 6 digits.',
            'area_charges.*.pincode.distinct' => 'Each pincode can have only one area charge.',
            'area_charges.*.charge.required' => 'Each area charge needs an amount.',
            'area_charges.*.charge.*' => 'Area charges must be a whole amount from ₹0 to ₹10,000.',
            'favicon.dimensions' => 'Use a square favicon no larger than 1024 × 1024.',
            'seo.*.*.max' => 'Keep this under 300 characters.',
        ];
    }

    /** An area charge only makes sense for a pincode the store delivers to. */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                [$cod, $online] = [$this->toggle('cod_enabled'), $this->toggle('online_enabled')];
                if ($online && ! Razorpay::configured()) {
                    $validator->errors()->add('online_enabled', 'Add the Razorpay API keys to the .env file before switching on online payment.');
                }
                if (! $cod && ! $online) {
                    $validator->errors()->add('cod_enabled', 'Keep at least one payment method switched on.');
                }

                $pincodes = (array) $this->input('pincodes');
                foreach ((array) $this->input('area_charges') as $i => $row) {
                    $pin = $row['pincode'] ?? null;
                    if (filled($pin) && ! in_array($pin, $pincodes, true)) {
                        $validator->errors()->add("area_charges.$i.pincode", "$pin is not in your delivery pincodes.");
                    }
                }
            },
        ];
    }

    /** Validated input in the shape App\Services\StoreSettings stores. */
    public function settings(): array
    {
        $v = $this->validated();

        return [
            'brand' => trim($v['brand']),
            'phone' => trim($v['phone'] ?? ''),
            'whatsapp' => $v['whatsapp'] ?? '',
            'email' => $v['email'] ?? '',
            'address' => trim($v['address'] ?? ''),
            'social' => array_map(
                fn ($key) => $v['social'][$key] ?? '',
                ['facebook' => 'facebook', 'instagram' => 'instagram', 'youtube' => 'youtube', 'twitter' => 'twitter'],
            ),
            'min_order' => (int) $v['min_order'],
            'delivery_charge' => (int) $v['delivery_charge'],
            'service_city' => trim($v['service_city']),
            'service_pincodes' => $v['pincodes'],
            'area_charges' => array_map(
                fn ($row) => ['pincode' => (string) $row['pincode'], 'charge' => (int) $row['charge']],
                $v['area_charges'] ?? [],
            ),
            'demo_prices' => $this->boolean('demo_prices'),
            'cod_enabled' => $this->toggle('cod_enabled'),
            'online_enabled' => $this->toggle('online_enabled'),
            'registration_open' => $this->toggle('registration_open'),
            'guest_checkout' => $this->toggle('guest_checkout'),
            'seo' => collect(Locale::LANGS)->mapWithKeys(fn ($lang) => [$lang => [
                'description' => trim($v['seo'][$lang]['description'] ?? $this->saved('seo')[$lang]['description'] ?? ''),
                'keywords' => trim($v['seo'][$lang]['keywords'] ?? $this->saved('seo')[$lang]['keywords'] ?? ''),
            ]])->all(),
        ];
    }

    /** A switch from the form, or its saved value when the form did not send it. */
    private function toggle(string $key): bool
    {
        return $this->has($key) ? $this->boolean($key) : (bool) $this->saved($key);
    }

    private function saved(string $key): mixed
    {
        return app(StoreSettings::class)->get($key);
    }
}
