<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlogPostRequest extends FormRequest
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
            'slug' => ['required', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('blog_posts', 'slug')->ignore($this->route('post'))],
            'title_gu' => ['required', 'string', 'max:160'],
            'title_en' => ['required', 'string', 'max:160'],
            'title_hi' => ['nullable', 'string', 'max:160'],
            'excerpt_gu' => ['required', 'string', 'max:400'],
            'excerpt_en' => ['required', 'string', 'max:400'],
            'excerpt_hi' => ['nullable', 'string', 'max:400'],
            'body_gu' => ['required', 'string', 'max:20000'],
            'body_en' => ['required', 'string', 'max:20000'],
            'body_hi' => ['nullable', 'string', 'max:20000'],
            'tag_gu' => ['required', 'string', 'max:40'],
            'tag_en' => ['required', 'string', 'max:40'],
            'tag_hi' => ['nullable', 'string', 'max:40'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=320,min_height=200'],
            'remove_image' => ['boolean'],
            'published_on' => ['required', 'date_format:Y-m-d'],
            'is_published' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title_gu.required' => 'Enter the Gujarati title.',
            'title_en.required' => 'Enter the English title.',
            'excerpt_gu.required' => 'Enter a short Gujarati summary.',
            'excerpt_en.required' => 'Enter a short English summary.',
            'body_gu.required' => 'Write the Gujarati article.',
            'body_en.required' => 'Write the English article.',
            'tag_gu.required' => 'Enter the Gujarati tag.',
            'tag_en.required' => 'Enter the English tag.',
            'slug.regex' => 'Use lowercase letters, numbers and single dashes, e.g. surti-sev.',
            'slug.unique' => 'Another post already uses this web address.',
            'published_on.required' => 'Pick the date shown on the post.',
            'published_on.date_format' => 'Pick a valid date.',
            'image.dimensions' => 'The cover must be at least 320 × 200 pixels.',
            'image.max' => 'The cover must be 2 MB or smaller.',
        ];
    }

    /** Validated fields for the model (image handled separately). */
    public function fields(): array
    {
        return collect($this->validated())->except(['image', 'remove_image'])
            ->put('is_published', $this->boolean('is_published'))
            ->all();
    }
}
