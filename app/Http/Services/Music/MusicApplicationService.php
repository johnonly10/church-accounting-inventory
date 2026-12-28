<?php

namespace App\Http\Services\Music;

use App\Http\Services\Shared\Ministry\MinistryApplicationService;

class MusicApplicationService extends MinistryApplicationService
{
    public function role(): string
    {
        return 'MUSIC';
    }
}
