<?php

namespace App\Http\Requests\Member\Profile;

use App\Models\Staff\Ministry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Members join these ministries with an application. Their own ministry can stay.
        $applyFirst = Ministry::withApplications()->pluck('id')->diff([$this->user()->ministry_id]);

        return [
            'name' => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'leader_id' => 'nullable|exists:leaders,id',
            'ministry_id' => [
                'nullable',
                'exists:ministries,id',
                Rule::notIn($applyFirst),
            ],
            'pepsol_type_id' => 'nullable|exists:pepsol_types,id',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'remove_image' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'ministry_id.not_in' => 'Send an application on the Ministry page to join this ministry.',
            'profile_image.uploaded' => 'The photo could not be uploaded. Choose one smaller than 2 MB.',
            'profile_image.max' => 'The photo must be smaller than 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'department_id' => 'department',
            'leader_id' => 'leader',
            'ministry_id' => 'ministry',
            'pepsol_type_id' => 'PEPSOL type',
            'profile_image' => 'photo',
        ];
    }
}
