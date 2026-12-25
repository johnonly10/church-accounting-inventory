<?php

namespace App\Http\Services\Maintenance;

use App\Http\Services\Shared\Ministry\MinistryApplicationService;

/**
 * The applications of members who want to join the maintenance ministry.
 */
class MaintenanceApplicationService extends MinistryApplicationService
{
    public function role(): string
    {
        return 'MAINTENANCE';
    }
}
