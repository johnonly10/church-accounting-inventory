<?php

namespace App\Http\Requests\Shared\Application;

use Illuminate\Foundation\Http\FormRequest;

class AnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reply' => 'nullable|string|max:2000',
        ];
    }
}
