<?php

namespace App\Http\Requests\Privacy;

use App\Models\Privacy\PrivacyRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePrivacyRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->roletype === 'PASTOR';
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(array_keys(PrivacyRequest::STATUSES))],
            // Closing a request without saying what was done leaves nothing to show later.
            'notes' => 'nullable|string|max:3000|required_if:status,completed,declined',
        ];
    }

    public function messages(): array
    {
        return ['notes.required_if' => 'Write down what was done, or why it was declined.'];
    }
}
