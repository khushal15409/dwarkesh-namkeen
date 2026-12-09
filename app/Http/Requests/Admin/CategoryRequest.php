<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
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
        return [
            'name_gu' => ['required', 'string', 'max:80'],
            'name_en' => ['required', 'string', 'max:80'],
            'name_hi' => ['nullable', 'string', 'max:80'],
            'slug' => ['required', 'string', 'max:60', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('categories', 'slug')->ignore($this->route('category'))],
            'description_gu' => ['nullable', 'string', 'max:1000'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'description_hi' => ['nullable', 'string', 'max:1000'],
            'ingredients_gu' => ['nullable', 'string', 'max:500'],
            'ingredients_en' => ['nullable', 'string', 'max:500'],
            'ingredients_hi' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=120,min_height=120'],
            'remove_image' => ['boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name_gu.required' => 'Enter the Gujarati name.',
            'name_en.required' => 'Enter the English name.',
            'slug.regex' => 'Use lowercase letters, numbers and single dashes, e.g. dry-fruits.',
            'slug.unique' => 'Another category already uses this web address.',
            'image.dimensions' => 'The image must be at least 120 × 120 pixels.',
            'image.max' => 'The image must be 2 MB or smaller.',
        ];
    }

    /** Validated fields for the model (image handled separately). */
    public function fields(): array
    {
        return collect($this->validated())->except(['image', 'remove_image'])
            ->put('is_active', $this->boolean('is_active'))
            ->all();
    }
}
