<?php

namespace App\Http\Requests\Dance;

use App\Models\Dance\DanceAssignment;
use App\Models\Music\MusicEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The song and the choreography of a dancer.
 */
class UpdateDanceAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', DanceAssignment::class);
    }

    public function rules(): array
    {
        return [
            'music_lineup_id' => ['nullable', 'integer', Rule::exists('music_lineups', 'id')->where('music_event_id', $this->musicEvent()->id)],
            'choreography' => 'nullable|string|max:255',
            'video_link' => 'nullable|url:http,https|max:500',
        ];
    }

    protected function musicEvent(): MusicEvent
    {
        return $this->route('assignment')->musicEvent;
    }

    public function messages(): array
    {
        return [
            'music_lineup_id.exists' => 'Choose a song from the lineup of this event.',
            'video_link.url' => 'The video link must be a full web address, like https://youtube.com/...',
            'people.required' => 'Choose at least one dancer.',
            'people.*.in' => 'Choose people of the dance ministry.',
        ];
    }

    public function attributes(): array
    {
        return ['people.*' => 'person', 'music_lineup_id' => 'song'];
    }
}
