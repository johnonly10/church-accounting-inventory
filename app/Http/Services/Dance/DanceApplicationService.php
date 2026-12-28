<?php

namespace App\Http\Services\Dance;

use App\Http\Services\Shared\Ministry\MinistryApplicationService;

/**
 * The applications of members who want to join the dance ministry.
 */
class DanceApplicationService extends MinistryApplicationService
{
    public function role(): string
    {
        return 'DANCE';
    }
}
