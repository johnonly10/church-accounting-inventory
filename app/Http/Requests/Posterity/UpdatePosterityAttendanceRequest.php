<?php

namespace App\Http\Requests\Posterity;

use App\Models\Posterity\PosterityAttendance;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Correct one child who was marked wrong.
 */
class UpdatePosterityAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', $this->route('attendance'));
    }

    public function rules(): array
    {
        return ['status' => ['required', Rule::in(array_keys(PosterityAttendance::getStatusOptions()))]];
    }
}
