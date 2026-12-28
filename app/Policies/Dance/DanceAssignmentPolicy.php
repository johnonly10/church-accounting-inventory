<?php

namespace App\Policies\Dance;

use App\Policies\Shared\MinistryPolicy;

class DanceAssignmentPolicy extends MinistryPolicy
{
    protected function role(): string
    {
        return 'DANCE';
    }
}
