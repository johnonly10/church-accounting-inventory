<?php

namespace App\Policies\Posterity;

use App\Policies\Shared\BaseApplicationPolicy;

class PosterityApplicationPolicy extends BaseApplicationPolicy
{
    protected function role(): string
    {
        return 'POSTERITY';
    }
}
