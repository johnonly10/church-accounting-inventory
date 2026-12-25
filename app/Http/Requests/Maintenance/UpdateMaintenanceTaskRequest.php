<?php

namespace App\Http\Requests\Maintenance;

use App\Models\Maintenance\MaintenanceTask;
use Illuminate\Validation\Rule;

/**
 * A task that exists also has a status.
 */
class UpdateMaintenanceTaskRequest extends StoreMaintenanceTaskRequest
{
    public function rules(): array
    {
        return parent::rules() + [
            'status' => ['required', Rule::in(array_keys(MaintenanceTask::getStatusOptions()))],
        ];
    }
}
