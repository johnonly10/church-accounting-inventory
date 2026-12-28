<?php

namespace App\Http\Requests\Music;

use App\Http\Services\Music\MusicAvailabilityService;
use App\Models\Music\MusicAssignment;
use App\Models\Music\MusicEvent;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * A new event with its team, practices and songs in one go. Only the event itself is required.
 */
class StoreMusicEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', MusicEvent::class);
    }

    public function rules(): array
    {
        return [
            'event_id' => 'nullable|integer|exists:events,id',
            'name' => 'required|string|max:255',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:2000',
            'team' => ['nullable', 'array:' . implode(',', array_keys(MusicAssignment::SLOTS))],
            'team.*' => ['nullable', 'integer', Rule::in($this->people())],
            'practices' => 'nullable|array|max:20',
            'practices.*.date' => 'required|date_format:Y-m-d',
            'practices.*.from' => 'required|date_format:H:i',
            'practices.*.to' => 'required|date_format:H:i|after:practices.*.from',
            'practices.*.location' => 'required|string|max:255',
        ] + StoreMusicLineupRequest::songRules();
    }

    protected function people(): array
    {
        return User::servingIn('MUSIC')->pluck('id')->all();
    }

    public function after(MusicAvailabilityService $availability): array
    {
        return [function (Validator $validator) use ($availability) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $start = Carbon::parse($this->input('starts_at'));
            $team = array_filter($this->input('team') ?? []);
            $busy = $availability->busy($start, Carbon::parse($this->input('ends_at')), array_unique($team), $this->route('event'));
            $taken = [];

            // Who already plays something that is not on the form, like a second drummer.
            $plays = ($this->route('event')?->others() ?? collect())->whereIn('part', MusicAssignment::INSTRUMENTS)->pluck('part', 'user_id')->all();

            foreach ($team as $slot => $id) {
                $part = MusicAssignment::SLOTS[$slot];

                if (isset($busy[$id])) {
                    $validator->errors()->add("team.{$slot}", "This person is already assigned to {$busy[$id]} at this time.");
                } elseif (in_array([$part, $id], $taken)) {
                    $validator->errors()->add("team.{$slot}", 'This person is already chosen as ' . strtolower($part) . '.');
                } elseif (in_array($part, MusicAssignment::INSTRUMENTS)) {
                    if (isset($plays[$id])) {
                        $validator->errors()->add("team.{$slot}", 'This person is already chosen as ' . strtolower($plays[$id]) . '. One person can play one instrument, and can also sing.');
                    }

                    $plays[$id] = $part;
                }

                $taken[] = [$part, $id];
            }

            foreach ($this->input('practices') ?? [] as $i => $practice) {
                // A practice that is already saved can stay where it is.
                if (empty($practice['id']) && Carbon::parse("{$practice['date']} {$practice['to']}")->gt($start)) {
                    $validator->errors()->add("practices.{$i}.date", 'A practice must be before the event.');
                }
            }
        }];
    }

    public function messages(): array
    {
        return StoreMusicLineupRequest::songMessages() + [
            'team.*.in' => 'Choose a person of the music ministry.',
            'practices.*.to.after' => 'A practice must end after it starts.',
        ];
    }

    public function attributes(): array
    {
        return [
            'event_id' => 'church event',
            'starts_at' => 'start',
            'ends_at' => 'end',
            'practices.*.date' => 'practice date',
            'practices.*.from' => 'practice start',
            'practices.*.to' => 'practice end',
            'practices.*.location' => 'practice place',
        ];
    }
}
