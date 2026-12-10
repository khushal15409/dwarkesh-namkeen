<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    public function rules(): array
    {
        return [
            'question_gu' => ['required', 'string', 'max:200'],
            'question_en' => ['required', 'string', 'max:200'],
            'question_hi' => ['nullable', 'string', 'max:200'],
            'answer_gu' => ['required', 'string', 'max:2000'],
            'answer_en' => ['required', 'string', 'max:2000'],
            'answer_hi' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'question_gu.required' => 'Enter the Gujarati question.',
            'question_en.required' => 'Enter the English question.',
            'answer_gu.required' => 'Enter the Gujarati answer.',
            'answer_en.required' => 'Enter the English answer.',
        ];
    }
}
