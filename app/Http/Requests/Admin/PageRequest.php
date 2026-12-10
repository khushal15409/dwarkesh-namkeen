<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;

/** Texts of one fixed page. Gujarati and English are required; Hindi falls back to English when empty. */
class PageRequest extends FormRequest
{
    private const LANG_NAMES = ['gu' => 'Gujarati', 'en' => 'English', 'hi' => 'Hindi'];

    public function authorize(): bool
    {
        return $this->user('admin') !== null;
    }

    public function rules(): array
    {
        $rules = [];
        foreach (Page::LANGS as $lang) {
            $need = $lang === 'hi' ? 'nullable' : 'required';
            $rules['title_'.$lang] = [$need, 'string', 'max:120'];
            $rules['note_'.$lang] = ['nullable', 'string', 'max:300'];

            if ($this->page()->isAbout()) {
                $rules['lead_'.$lang] = [$need, 'string', 'max:200'];
                $rules['intro_'.$lang] = [$need, 'string', 'max:1000'];
                $rules['body_'.$lang] = [$need, 'string', 'max:1000'];
                $rules['values_'.$lang] = ['nullable', 'array', 'size:4'];
                $rules['values_'.$lang.'.*'] = [$need, 'string', 'max:40'];
            } else {
                // One point per line; "|" is the separator the storefront splits on.
                $rules['points_'.$lang] = [$need, 'string', 'max:5000', 'not_regex:/\|/'];
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        $messages = [];
        foreach (self::LANG_NAMES as $lang => $name) {
            $messages += [
                "title_$lang.required" => "Enter the $name title.",
                "lead_$lang.required" => "Enter the $name headline.",
                "intro_$lang.required" => "Enter the $name first paragraph.",
                "body_$lang.required" => "Enter the $name second paragraph.",
                "values_$lang.*.required" => "Enter all four $name highlights.",
                "points_$lang.required" => "Add at least one $name point.",
                "points_$lang.not_regex" => 'Points cannot contain the | character.',
            ];
        }

        return $messages;
    }

    /** Validated input in the model's column shape. */
    public function fields(): array
    {
        $fields = [];
        foreach (Page::LANGS as $lang) {
            $fields['title_'.$lang] = $this->validated('title_'.$lang);
            $fields['content_'.$lang] = $this->contentFor($lang);
        }

        return $fields;
    }

    private function contentFor(string $lang): array
    {
        $note = (string) $this->validated('note_'.$lang);

        if ($this->page()->isAbout()) {
            return [
                'lead' => (string) $this->validated('lead_'.$lang),
                'intro' => (string) $this->validated('intro_'.$lang),
                'body' => (string) $this->validated('body_'.$lang),
                'values' => array_map('strval', array_values($this->validated('values_'.$lang) ?? [])),
                'note' => $note,
            ];
        }

        $points = preg_split('/\R/u',(string) $this->validated('points_'.$lang));

        return [
            'points' => array_values(array_filter(array_map('trim', $points), 'strlen')),
            'note' => $note,
        ];
    }

    private function page(): Page
    {
        return $this->route('page');
    }
}
