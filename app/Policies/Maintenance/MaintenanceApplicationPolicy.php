<?php

namespace App\Policies\Maintenance;

use App\Policies\Shared\BaseApplicationPolicy;

class MaintenanceApplicationPolicy extends BaseApplicationPolicy
{
    protected function role(): string
    {
        return 'MAINTENANCE';
    }
}
