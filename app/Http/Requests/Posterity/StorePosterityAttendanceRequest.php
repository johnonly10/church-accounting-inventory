<?php

namespace App\Http\Requests\Posterity;

use App\Models\Posterity\PosterityAttendance;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * The attendance of an event: a status for each registration, empty when not marked yet.
 */
class StorePosterityAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', PosterityAttendance::class);
    }

    public function rules(): array
    {
        return [
            'attendance' => 'required|array',
            'attendance.*' => ['nullable', Rule::in(array_keys(PosterityAttendance::getStatusOptions()))],
        ];
    }
}
