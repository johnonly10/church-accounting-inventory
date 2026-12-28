<?php

namespace App\Http\Services\Ushering;

use App\Http\Services\Shared\Ministry\MinistryApplicationService;

class ApplicationService extends MinistryApplicationService
{
    public function role(): string
    {
        return 'USHERING';
    }
}
