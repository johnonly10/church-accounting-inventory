<?php

namespace App\Http\Requests\Posterity;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePosterityParticipantRequest extends FormRequest
{
    /**
     * The details of a child, also used when a new child is registered.
     */
    public const RULES = [
        'name' => 'required|string|max:255',
        'birthdate' => 'required|date|before:today|after:-22 years',
        'medical_notes' => 'nullable|string|max:2000',
        'emergency_contact' => 'required|string|max:255',
        'emergency_number' => 'required|string|max:50',
        'health_consent' => 'exclude_without:medical_notes|accepted',
    ];

    public const ATTRIBUTES = [
        'name' => 'name of the child',
        'medical_notes' => 'medical notes',
        'emergency_contact' => 'emergency contact',
        'emergency_number' => 'emergency number',
    ];

    public const MESSAGES = [
        'health_consent.accepted' => 'Please check the box, so we may keep these medical notes. You can also leave the notes empty.',
        'birthdate.after' => 'Children and young people up to 21 can be registered.',
        'birthdate.before' => 'The birthdate must be in the past.',
    ];

    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('participant'));
    }

    public function rules(): array
    {
        return self::RULES;
    }

    public function messages(): array
    {
        return self::MESSAGES;
    }

    public function attributes(): array
    {
        return self::ATTRIBUTES;
    }
}
