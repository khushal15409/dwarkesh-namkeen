<?php

namespace App\Http\Requests\Admin;

use App\Models\HomeSectionItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** sections[<key>][] = product ids in display order. A section left out of the request (no products) is cleared. */
class UpdateHomeSectionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    public function rules(): array
    {
        $rules = [
            'sections' => ['nullable', 'array:'.implode(',', array_keys(HomeSectionItem::SECTIONS))],
            'sections.*' => ['array', 'max:'.HomeSectionItem::MAX_PER_SECTION],
        ];
        // One rule per section: `distinct` on sections.*.* would also forbid a product in two sections.
        foreach (array_keys(HomeSectionItem::SECTIONS) as $key) {
            $rules["sections.$key.*"] = ['integer', 'distinct', Rule::exists('products', 'id')];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'sections.*.max' => 'A section can hold up to '.HomeSectionItem::MAX_PER_SECTION.' products.',
            'sections.*.*.distinct' => 'A product can appear only once in a section.',
            'sections.*.*.exists' => 'One of the products no longer exists. Reload the page and try again.',
        ];
    }

    /** @return array<string, list<int>> every section key, with its product ids in order */
    public function sections(): array
    {
        $sent = $this->validated('sections') ?? [];

        return collect(HomeSectionItem::SECTIONS)
            ->map(fn ($label, $key) => array_map('intval', array_values($sent[$key] ?? [])))
            ->all();
    }
}
