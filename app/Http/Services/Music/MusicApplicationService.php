<?php

namespace App\Http\Services\Music;

use App\Http\Services\Shared\Ministry\MinistryApplicationService;

/**
 * The applications of members who want to join the music ministry.
 */
class MusicApplicationService extends MinistryApplicationService
{
    public function role(): string
    {
        return 'MUSIC';
    }
}
