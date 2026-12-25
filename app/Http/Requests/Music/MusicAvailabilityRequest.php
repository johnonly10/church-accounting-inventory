<?php

namespace App\Http\Requests\Music;

use App\Models\Music\MusicEvent;
use Illuminate\Foundation\Http\FormRequest;

/**
 * The time to check who is free.
 */
class MusicAvailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', MusicEvent::class);
    }

    public function rules(): array
    {
        return [
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'event' => 'nullable|integer|exists:music_events,id',
        ];
    }
}
