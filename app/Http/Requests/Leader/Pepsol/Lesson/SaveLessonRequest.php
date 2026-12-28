<?php

namespace App\Http\Requests\Leader\Pepsol\Lesson;

use Illuminate\Foundation\Http\FormRequest;

class SaveLessonRequest extends FormRequest
{
    private const PARTS = 'header,body,end,conclusion';

    private const BLOCKS = 'heading,subheading,paragraph,quote,scripture,question,prayer,list,divider';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'category' => 'nullable|exists:pepsol_categories,id',
            'type' => 'nullable|exists:pepsol_types,id',
            // The lessons table needs both.
            'pepsol_name_id' => 'required|exists:pepsol_names,id',
            'pepsol_topic_id' => 'required|exists:pepsol_topics,id',
            'lesson_id' => 'nullable|integer',
            'status' => 'required|in:published,draft',

            'description' => 'nullable|string|max:10000',
            'guidelines' => 'nullable|string|max:10000',
            'orientation' => 'nullable|string|max:10000',

            'lesson_title' => 'required|string|max:255',
            'lesson_subtitle' => 'nullable|string|max:255',
            'lesson_summary' => 'nullable|string|max:10000',
            'lesson_cover' => 'nullable|image|max:2048',
            'remove_lesson_cover' => 'nullable|boolean',
        ];

        // "parts" is the create form. "existing_parts" and "new_parts" are the edit form.
        foreach (['parts', 'existing_parts', 'new_parts'] as $group) {
            $rules[$group] = 'nullable|array';
            $rules["{$group}.*.part_key"] = 'required|in:' . self::PARTS;

            foreach (['blocks', 'new_blocks'] as $blocks) {
                $rules["{$group}.*.{$blocks}"] = 'nullable|array';
                $rules["{$group}.*.{$blocks}.*.block_type"] = 'required|in:' . self::BLOCKS;
                $rules["{$group}.*.{$blocks}.*.reference"] = 'nullable|string|max:255';
                $rules["{$group}.*.{$blocks}.*.sort_order"] = 'nullable|integer|between:0,1000000';
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'pepsol_name_id.required' => 'Please select a name for this session.',
            'pepsol_topic_id.required' => 'Please select a topic for this session.',
            'lesson_title.required' => 'Please enter a session title.',
            '*.*.part_key.required' => 'Please choose a type for every section.',
            '*.*.*.*.reference.max' => 'A reference can have 255 characters at most.',
        ];
    }
}
