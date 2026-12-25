<?php

namespace App\Http\Requests\Shared\Ministry;

use App\Models\Shared\Practice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PracticeAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', $this->route('practice'));
    }

    public function rules(): array
    {
        return [
            'attendance' => 'required|array',
            'attendance.*' => ['nullable', Rule::in(array_keys(Practice::getAttendanceOptions()))],
        ];
    }
}
