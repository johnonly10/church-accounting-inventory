<?php

namespace App\Http\Services\Maintenance;

use App\Http\Services\Shared\Ministry\MinistryApplicationService;

class MaintenanceApplicationService extends MinistryApplicationService
{
    public function role(): string
    {
        return 'MAINTENANCE';
    }
}
