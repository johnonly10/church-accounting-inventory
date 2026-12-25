<?php

namespace App\Policies\Maintenance;

use App\Models\Maintenance\MaintenanceTask;
use App\Models\User;
use App\Policies\Shared\MinistryPolicy;

class MaintenanceTaskPolicy extends MinistryPolicy
{
    protected function role(): string
    {
        return 'MAINTENANCE';
    }

    /**
     * People who work on a task can say how far it is.
     */
    public function respond(User $user, MaintenanceTask $task): bool
    {
        return $task->assignments()->where('user_id', $user->id)->exists();
    }
}
