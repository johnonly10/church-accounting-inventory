<?php

namespace App\Http\Services\Posterity;

use App\Http\Services\Shared\Ministry\MinistryApplicationService;

/**
 * The applications of members who want to help in the posterity ministry.
 */
class PosterityApplicationService extends MinistryApplicationService
{
    public function role(): string
    {
        return 'POSTERITY';
    }
}
