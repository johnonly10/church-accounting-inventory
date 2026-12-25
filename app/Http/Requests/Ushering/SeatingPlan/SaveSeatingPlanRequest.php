<?php

namespace App\Http\Requests\Ushering\SeatingPlan;

use App\Http\Services\Ushering\SeatingPlanService;
use App\Models\Ushering\SeatingPlan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SaveSeatingPlanRequest extends FormRequest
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
        $setup = $this->input('setup');
        $sections = array_keys(SeatingPlan::getSections(is_string($setup) ? $setup : ''));

        return [
            'name' => 'required|string|max:255',
            'event_id' => 'nullable|integer|exists:events,id',
            'starts_at' => 'required|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'facilitators' => 'nullable|array|max:50',
            'facilitators.*' => 'array',
            'facilitators.*.user_id' => ['required', Rule::in(app(SeatingPlanService::class)->people($this->route('seatingPlan'))->keys())],
            'facilitators.*.duty' => 'nullable|string|max:255',
            'facilitators.*.time_from' => 'nullable|date_format:H:i',
            'facilitators.*.time_to' => ['nullable', 'date_format:H:i', 'after:facilitators.*.time_from'],
            'setup' => ['required', 'string', Rule::in(array_keys(SeatingPlan::getSetupOptions()))],
            'notes' => 'nullable|string|max:2000',
            'sections' => ['required', 'array:' . implode(',', $sections)],
            'sections.*' => 'array|max:50',
            'sections.*.*' => 'array',
            'sections.*.*.row_count' => 'required|integer|min:1|max:50',
            'sections.*.*.left_seats' => 'nullable|integer|min:0|max:50',
            'sections.*.*.left_gap' => 'nullable|integer|min:0|max:20',
            'sections.*.*.middle_seats' => 'nullable|integer|min:0|max:50',
            'sections.*.*.right_gap' => 'nullable|integer|min:0|max:20',
            'sections.*.*.right_seats' => 'nullable|integer|min:0|max:50',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $total = 0;

                foreach ($this->input('sections') as $lines) {
                    foreach ($lines as $line) {
                        $seats = (int) ($line['left_seats'] ?? 0) + (int) ($line['middle_seats'] ?? 0) + (int) ($line['right_seats'] ?? 0);

                        if ($seats === 0) {
                            $validator->errors()->add('sections', 'Every line needs at least one seat. Remove the lines you do not use.');

                            return;
                        }

                        $total += $seats * (int) $line['row_count'];
                    }
                }

                if ($total > SeatingPlan::MAX_SEATS) {
                    $validator->errors()->add('sections', 'A plan can have up to ' . number_format(SeatingPlan::MAX_SEATS) . ' seats. This one has ' . number_format($total) . '.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'facilitators.*.user_id.required' => 'Choose a person for every facilitator, or remove the line.',
            'facilitators.*.user_id.in' => 'Choose a facilitator from the list.',
            'facilitators.*.time_to.after' => 'A facilitator must end after they start.',
            'sections.required' => 'Add at least one line of seats.',
        ];
    }

    public function attributes(): array
    {
        return [
            'event_id' => 'event',
            'starts_at' => 'start',
            'ends_at' => 'end',
            'facilitators.*.duty' => 'duty',
            'facilitators.*.time_from' => 'time',
            'facilitators.*.time_to' => 'time',
            'sections.*.*.row_count' => 'number of rows',
            'sections.*.*.left_seats' => 'number of seats',
            'sections.*.*.left_gap' => 'gap',
            'sections.*.*.middle_seats' => 'number of seats',
            'sections.*.*.right_gap' => 'gap',
            'sections.*.*.right_seats' => 'number of seats',
        ];
    }
}
