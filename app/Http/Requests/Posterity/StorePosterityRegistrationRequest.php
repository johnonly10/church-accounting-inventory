<?php

namespace App\Http\Requests\Posterity;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * A guardian registers a child they added before, or a new child with all details.
 */
class StorePosterityRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->roletype === 'MEMBER';
    }

    public function rules(): array
    {
        return [
            'participant_id' => [
                'nullable', 'integer',
                Rule::exists('posterity_participants', 'id')->where('guardian_id', $this->user()->id),
            ],
        ] + ($this->filled('participant_id') ? [] : UpdatePosterityParticipantRequest::RULES);
    }

    public function messages(): array
    {
        return UpdatePosterityParticipantRequest::MESSAGES + ['participant_id.exists' => 'Choose one of your children.'];
    }

    public function attributes(): array
    {
        return UpdatePosterityParticipantRequest::ATTRIBUTES + ['participant_id' => 'child'];
    }
}
