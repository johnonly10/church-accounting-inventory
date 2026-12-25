<?php

namespace App\Http\Requests\Media;

use App\Models\Media\MediaAssignment;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', MediaAssignment::class);
    }

    /**
     * The list has events of the website, like "3", and services of the music ministry, like "service-3".
     */
    protected function prepareForValidation(): void
    {
        $chosen = $this->input('event_id');
        $service = is_string($chosen) && preg_match('/^service-(\d+)$/', $chosen, $match) ? (int) $match[1] : null;

        $this->merge(['music_event_id' => $service, 'event_id' => $service ? null : $chosen]);
    }

    public function rules(): array
    {
        return [
            'event_id' => 'nullable|required_without:music_event_id|integer|exists:events,id',
            'music_event_id' => 'nullable|integer|exists:music_events,id',
            'user_id' => ['required', Rule::in($this->people())],
            'duty' => [
                'required', 'string', 'max:100',
                Rule::unique('media_assignments')
                    ->where('event_id', $this->input('event_id'))
                    ->where('music_event_id', $this->input('music_event_id'))
                    ->where('user_id', $this->integer('user_id'))
                    ->ignore($this->route('assignment')),
            ],
            'notes' => 'nullable|string|max:255',
        ];
    }

    protected function people(): array
    {
        return User::servingIn('MEDIA')->pluck('id')->all();
    }

    public function messages(): array
    {
        return [
            'event_id.required_without' => 'Choose an event.',
            'user_id.in' => 'Choose a person of the media ministry.',
            'duty.unique' => 'This person already has this duty at this event.',
        ];
    }

    public function attributes(): array
    {
        return ['event_id' => 'event', 'user_id' => 'person'];
    }
}
