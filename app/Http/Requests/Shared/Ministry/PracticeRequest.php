<?php

namespace App\Http\Requests\Shared\Ministry;

use Illuminate\Foundation\Http\FormRequest;

abstract class PracticeRequest extends FormRequest
{
    abstract protected function model(): string;

    public function authorize(): bool
    {
        return $this->user()->can('manage', $this->model());
    }

    public function rules(): array
    {
        return [
            'music_event_id' => 'nullable|integer|exists:music_events,id',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'location' => 'required|string|max:255',
            'notes' => 'nullable|string|max:2000',
        ];
    }

    public function attributes(): array
    {
        return ['music_event_id' => 'music event', 'starts_at' => 'start', 'ends_at' => 'end'];
    }
}
