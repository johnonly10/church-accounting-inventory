<?php

namespace App\Policies\Posterity;

use App\Policies\Shared\MinistryPolicy;

class PosterityAttendancePolicy extends MinistryPolicy
{
    protected function role(): string
    {
        return 'POSTERITY';
    }
}
