<?php

namespace App\Policies\Dance;

use App\Policies\Shared\BaseApplicationPolicy;

class DanceApplicationPolicy extends BaseApplicationPolicy
{
    protected function role(): string
    {
        return 'DANCE';
    }
}
