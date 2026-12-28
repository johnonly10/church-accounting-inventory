<?php

namespace App\Http\Services\Dance;

use App\Http\Services\Shared\Ministry\MinistryApplicationService;

class DanceApplicationService extends MinistryApplicationService
{
    public function role(): string
    {
        return 'DANCE';
    }
}
