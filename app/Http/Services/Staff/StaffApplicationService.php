<?php

namespace App\Http\Services\Staff;

use App\Http\Services\Shared\Ministry\MinistryApplicationService;

class StaffApplicationService extends MinistryApplicationService
{
    public function role(): string
    {
        return 'STAFF';
    }
}
