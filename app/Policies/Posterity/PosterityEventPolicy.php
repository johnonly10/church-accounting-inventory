<?php

namespace App\Policies\Posterity;

use App\Policies\Shared\MinistryPolicy;

class PosterityEventPolicy extends MinistryPolicy
{
    protected function role(): string
    {
        return 'POSTERITY';
    }
}
