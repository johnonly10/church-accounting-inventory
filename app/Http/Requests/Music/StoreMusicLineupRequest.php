<?php

namespace App\Http\Requests\Music;

use App\Models\Music\MusicLineup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The whole lineup of an event, in the order it is played. An empty list clears it.
 */
class StoreMusicLineupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', MusicLineup::class);
    }

    /**
     * The details of the songs, also used when a new event is posted.
     */
    public static function songRules(): array
    {
        return [
            'songs' => 'nullable|array|max:50',
            'songs.*' => 'array',
            'songs.*.title' => 'required|string|max:255',
            'songs.*.artist' => 'nullable|string|max:255',
            'songs.*.link' => 'nullable|url:http,https|max:500',
            'songs.*.song_key' => 'nullable|string|max:20',
            'songs.*.notes' => 'nullable|string|max:255',
        ];
    }

    public static function songMessages(): array
    {
        return [
            'songs.*.title.required' => 'Every song needs a title. Remove the lines you do not use.',
            'songs.*.link.url' => 'A song link must be a full web address, like https://youtube.com/...',
        ];
    }

    public function rules(): array
    {
        return self::songRules() + [
            'songs.*.id' => ['nullable', 'integer', 'distinct', Rule::exists('music_lineups', 'id')->where('music_event_id', $this->route('event')->id)],
        ];
    }

    public function messages(): array
    {
        return self::songMessages() + [
            'songs.*.id.exists' => 'The lineup was changed by someone else. Reload the page and try again.',
        ];
    }
}
