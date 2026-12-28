<?php

namespace App\Http\Requests\Music;

use App\Models\Music\MusicAssignment;
use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMusicAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', MusicAssignment::class);
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', Rule::in(User::servingIn('MUSIC')->pluck('id'))],
            'part' => [
                'required', 'string', 'max:100',
                Rule::unique('music_assignments')->where('music_event_id', $this->route('event')->id)->where('user_id', $this->integer('user_id')),
                $this->oneInstrument(...),
            ],
        ];
    }

    /**
     * One person plays one instrument at an event. Singing next to it is fine.
     */
    private function oneInstrument(string $attribute, mixed $value, Closure $fail): void
    {
        $instruments = array_map('strtolower', MusicAssignment::INSTRUMENTS);

        if (!is_string($value) || !in_array(strtolower(trim($value)), $instruments)) {
            return;
        }

        $plays = $this->route('event')->assignments()->where('user_id', $this->integer('user_id'))->pluck('part')
            ->first(fn($part) => in_array(strtolower($part), $instruments) && strtolower($part) !== strtolower(trim($value)));

        if ($plays) {
            $fail('This person is already ' . strtolower($plays) . ' at this event. One person can play one instrument, and can also sing.');
        }
    }

    public function messages(): array
    {
        return [
            'user_id.in' => 'Choose a person of the music ministry.',
            'part.unique' => 'This person already has this part at this event.',
        ];
    }

    public function attributes(): array
    {
        return ['user_id' => 'person'];
    }
}
