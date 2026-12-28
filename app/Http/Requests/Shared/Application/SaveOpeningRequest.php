<?php

namespace App\Http\Requests\Shared\Application;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveOpeningRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_open' => 'required|boolean',
            'slots' => 'required|integer|min:0|max:1000',
            'closes_at' => ['nullable', 'date', Rule::when($this->boolean('is_open'), 'after:now')],
            'message' => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'closes_at.after' => 'The last day to apply must be in the future.',
        ];
    }
}
