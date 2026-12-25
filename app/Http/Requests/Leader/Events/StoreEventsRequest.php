<?php

namespace App\Http\Requests\Leader\Events;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'start_at' => 'required|date',
            'ends_at' => 'required|date|after:start_at',
            'location' => 'required|string|max:255',
            'image_path' => 'required|image|mimes:png,jpg,jpeg,gif|max:2048',
        ] + $this->detailRules('ends_at');
    }

    /**
     * The optional details. $end is the field or the date that joining cannot go past.
     */
    protected function detailRules(string $end): array
    {
        return [
            'audience' => 'nullable|string|max:255',
            'speaker' => 'nullable|string|max:255',
            'program' => 'nullable|string|max:5000',
            'reminders' => 'nullable|string|max:5000',
            'fee' => 'nullable|numeric|decimal:0,2|min:0|max:999999.99',
            'capacity' => 'nullable|integer|min:1|max:100000',
            'join_until' => ['nullable', 'date', "before_or_equal:{$end}"],
            'contact_person' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'join_until.before_or_equal' => 'The last day to join cannot be after the event ends.',
        ];
    }
}
