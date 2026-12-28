<?php

namespace App\Http\Requests\Posterity;

use App\Models\Posterity\PosterityEvent;
use Illuminate\Foundation\Http\FormRequest;

class StorePosterityEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', PosterityEvent::class);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'location' => 'required|string|max:255',
            'min_age' => 'nullable|integer|min:0|max:21',
            'max_age' => ['nullable', 'integer', 'min:' . (is_numeric($this->min_age) ? (int) $this->min_age : 0), 'max:21'],
            'capacity' => 'nullable|integer|min:1|max:10000',
            'is_open' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return ['max_age.min' => 'The oldest age cannot be lower than the youngest age.'];
    }

    public function attributes(): array
    {
        return ['starts_at' => 'start', 'ends_at' => 'end', 'min_age' => 'youngest age', 'max_age' => 'oldest age', 'is_open' => 'registration'];
    }
}
