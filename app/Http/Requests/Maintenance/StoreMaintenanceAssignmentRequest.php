<?php

namespace App\Http\Requests\Maintenance;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Everyone who works on a task. No boxes checked means nobody.
 */
class StoreMaintenanceAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', $this->route('task'));
    }

    public function rules(): array
    {
        $allowed = User::servingIn('MAINTENANCE')->pluck('id')->merge($this->route('task')->assignments()->pluck('user_id'));

        return [
            'people' => 'nullable|array',
            'people.*' => ['integer', 'distinct', Rule::in($allowed)],
        ];
    }

    public function messages(): array
    {
        return ['people.*.in' => 'Choose people of the maintenance ministry.'];
    }
}
