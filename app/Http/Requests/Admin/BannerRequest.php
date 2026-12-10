<?php

namespace App\Http\Requests\Admin;

use App\Models\Banner;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    public function rules(): array
    {
        $placement = $this->input('placement');
        $rules = [
            'placement' => ['required', Rule::in(array_keys(Banner::PLACEMENTS))],
            'tone' => ['required', Rule::in(Banner::PLACEMENTS[$placement][1] ?? [])],
            // A path on this site (/shop/sev) or a full https address.
            'link' => ['nullable', 'string', 'max:255', 'regex:#^(/[^\s]*|https?://[^\s]+)$#'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072', 'dimensions:min_width=600,min_height=300'],
            'remove_image' => ['boolean'],
        ];
        foreach (['gu', 'en', 'hi'] as $lang) {
            $required = $lang === 'hi' ? 'nullable' : 'required';
            $rules += [
                "title_$lang" => [$required, 'string', 'max:160'],
                "eyebrow_$lang" => ['nullable', 'string', 'max:60'],
                "text_$lang" => ['nullable', 'string', 'max:400'],
                "points_$lang" => ['nullable', 'string', 'max:400'],
                "cta_$lang" => ['nullable', 'string', 'max:40'],
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title_gu.required' => 'Enter the Gujarati title.',
            'title_en.required' => 'Enter the English title.',
            'tone.in' => 'Pick a colour this kind of banner can use.',
            'link.regex' => 'Start with / for a page on this site (e.g. /shop/sev) or use a full https:// address.',
            'image.dimensions' => 'The image must be at least 600 × 300 pixels.',
            'image.max' => 'The image must be 3 MB or smaller.',
        ];
    }
}
