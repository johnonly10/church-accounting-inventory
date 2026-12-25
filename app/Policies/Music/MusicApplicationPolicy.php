<?php

namespace App\Policies\Music;

use App\Policies\Shared\BaseApplicationPolicy;

class MusicApplicationPolicy extends BaseApplicationPolicy
{
    protected function role(): string
    {
        return 'MUSIC';
    }
}
