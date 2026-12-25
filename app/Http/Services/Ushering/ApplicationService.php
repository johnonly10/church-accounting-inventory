<?php

namespace App\Http\Services\Ushering;

use App\Http\Services\Shared\Ministry\MinistryApplicationService;

/**
 * The applications of members who want to join the ushering ministry.
 */
class ApplicationService extends MinistryApplicationService
{
    public function role(): string
    {
        return 'USHERING';
    }
}
