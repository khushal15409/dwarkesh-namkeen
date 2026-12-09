<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Packs arrive as packs[<grams>][enabled|stock]; a pack is sold only when ticked,
 * and its stock input is sent only then (disabled inputs are not submitted).
 */
class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => strtolower(trim((string) $this->input('slug')))]);
    }

    public function rules(): array
    {
        $rules = [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name_gu' => ['required', 'string', 'max:120'],
            'name_en' => ['required', 'string', 'max:120'],
            'name_hi' => ['nullable', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('products', 'slug')->ignore($this->route('product'))],
            'price_per_kg' => ['required', 'integer', 'min:1', 'max:100000'],
            'mrp_per_kg' => ['required', 'integer', 'min:1', 'max:100000', 'gte:price_per_kg'],
            'packs' => ['array:'.implode(',', Product::WEIGHTS)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=200,min_height=200'],
            'remove_image' => ['boolean'],
            'is_offer' => ['boolean'],
            'is_active' => ['boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ];

        foreach (Product::WEIGHTS as $w) {
            $rules["packs.$w.enabled"] = ['boolean'];
            $rules["packs.$w.stock"] = ["required_if_accepted:packs.$w.enabled", 'nullable', 'integer', 'min:0', 'max:100000'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Pick a category.',
            'name_gu.required' => 'Enter the Gujarati name.',
            'name_en.required' => 'Enter the English name.',
            'slug.regex' => 'Use lowercase letters, numbers and single dashes, e.g. surti-sev.',
            'slug.unique' => 'Another product already uses this web address.',
            'mrp_per_kg.gte' => 'MRP cannot be lower than the selling price.',
            'packs.*.stock.required_if_accepted' => 'Enter the stock for this pack.',
            'packs.*.stock.*' => 'Stock must be a whole number from 0 to 1,00,000.',
            'image.dimensions' => 'The image must be at least 200 × 200 pixels.',
            'image.max' => 'The image must be 2 MB or smaller.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->weights() === []) {
                    $validator->errors()->add('packs', 'Tick at least one pack size to sell.');
                }
            },
        ];
    }

    /** Validated fields for the model (image handled separately). */
    public function fields(): array
    {
        $weights = $this->weights();

        return collect($this->validated())->except(['packs', 'image', 'remove_image'])
            ->merge([
                'weights' => $weights,
                'stock' => collect($weights)->mapWithKeys(fn ($w) => [$w => (int) $this->input("packs.$w.stock")])->all(),
                'is_offer' => $this->boolean('is_offer'),
                'is_active' => $this->boolean('is_active'),
            ])
            ->all();
    }

    /** @return list<int> ticked pack sizes, smallest first */
    private function weights(): array
    {
        return array_values(array_filter(Product::WEIGHTS, fn ($w) => $this->boolean("packs.$w.enabled")));
    }
}
