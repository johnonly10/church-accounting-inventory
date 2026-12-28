<?php

namespace App\Http\Services\Maintenance;

use App\Http\Services\Shared\Ministry\MinistryMemberService;

class MaintenanceMemberService extends MinistryMemberService
{
    public function role(): string
    {
        return 'MAINTENANCE';
    }
}
