<?php

namespace App\Http\Requests\Maintenance;

use App\Models\Maintenance\MaintenanceTask;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMaintenanceTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage', MaintenanceTask::class);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'priority' => ['required', Rule::in(array_keys(MaintenanceTask::getPriorityOptions()))],
            'due_at' => 'nullable|date',
        ];
    }

    public function attributes(): array
    {
        return ['due_at' => 'last day'];
    }
}
