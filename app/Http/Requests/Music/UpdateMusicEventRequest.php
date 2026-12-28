<?php

namespace App\Http\Requests\Music;

use Illuminate\Validation\Rule;

/**
 * Changes to an event. Practices and songs that stay bring their id, so their attendance and dancers stay too.
 */
class UpdateMusicEventRequest extends StoreMusicEventRequest
{
    public function rules(): array
    {
        $ofThisEvent = fn(string $table) => ['nullable', 'integer', 'distinct', Rule::exists($table, 'id')->where('music_event_id', $this->route('event')->id)];

        return parent::rules() + [
            'practices.*.id' => $ofThisEvent('music_practices'),
            'songs.*.id' => $ofThisEvent('music_lineups'),
        ];
    }

    /**
     * Someone who is already in the team can stay, also after leaving the ministry.
     */
    protected function people(): array
    {
        return [...parent::people(), ...$this->route('event')->assignments()->pluck('user_id')];
    }

    public function messages(): array
    {
        $changed = 'This event was changed by someone else. Reload the page and try again.';

        return parent::messages() + ['practices.*.id.exists' => $changed, 'songs.*.id.exists' => $changed];
    }
}
