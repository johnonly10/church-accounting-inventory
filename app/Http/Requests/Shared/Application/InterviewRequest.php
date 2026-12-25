<?php

namespace App\Http\Requests\Shared\Application;

use App\Models\Shared\MinistryApplication;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InterviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'interview_type' => ['sometimes', 'required', Rule::in(array_keys(MinistryApplication::getInterviewOptions()))],
            'interview_at' => 'required|date|after:now',
            'interview_place' => 'required|string|max:255',
            'interviewer_id' => ['nullable', Rule::in(User::servingIn($this->user()->roletype)->pluck('id'))],
        ];
    }

    public function messages(): array
    {
        return [
            'interview_at.after' => 'The date and time must be in the future.',
            'interviewer_id.in' => 'Choose a person from the list.',
        ];
    }
}
