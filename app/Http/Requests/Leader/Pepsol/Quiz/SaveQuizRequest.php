<?php

namespace App\Http\Requests\Leader\Pepsol\Quiz;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SaveQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pepsol_lesson_id' => 'required|exists:pepsol_lessons,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'instructions' => 'nullable|string|max:255',
            'passing_score' => 'required|integer|min:0|max:100',
            'allow_retake' => 'boolean',
            'max_attempts' => 'nullable|integer|min:1|max:1000000',
            'status' => 'required|in:draft,published',

            'questions' => 'required|array|min:1',
            'questions.*.id' => 'nullable|integer',
            'questions.*.question_text' => 'required|string|max:10000',
            'questions.*.explanation' => 'nullable|string|max:10000',
            'questions.*.reference' => 'nullable|string|max:255',
            'questions.*.points' => 'required|integer|min:1|max:1000000',
            'questions.*.sort_order' => 'required|integer|between:0,1000000',
            'questions.*.options' => 'required|array|min:2',
            'questions.*.options.*.id' => 'nullable|integer',
            'questions.*.options.*.option_text' => 'required|string|max:10000',
            'questions.*.options.*.is_correct' => 'required|boolean',
            'questions.*.options.*.sort_order' => 'required|integer|between:0,1000000',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $number = 0;

                foreach ($this->input('questions') as $question) {
                    $number++;

                    if (collect($question['options'])->filter(fn($option) => (bool) $option['is_correct'])->count() !== 1) {
                        $validator->errors()->add('questions', "Please select the correct answer for question {$number}.");
                    }
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'pepsol_lesson_id' => 'lesson',
            'questions.*.question_text' => 'question text',
            'questions.*.reference' => 'scripture reference',
            'questions.*.points' => 'points',
            'questions.*.options' => 'options',
            'questions.*.options.*.option_text' => 'option text',
        ];
    }

    public function quizData(): array
    {
        $data = $this->safe()->only([
            'pepsol_lesson_id', 'title', 'description', 'instructions', 'passing_score', 'max_attempts', 'status',
        ]);

        return ['allow_retake' => $this->boolean('allow_retake')] + $data;
    }
}
