<?php

namespace App\Policies\Music;

use App\Policies\Shared\MinistryPolicy;

class MusicLineupPolicy extends MinistryPolicy
{
    protected function role(): string
    {
        return 'MUSIC';
    }
}
