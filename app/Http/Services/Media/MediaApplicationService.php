<?php

namespace App\Http\Services\Media;

use App\Http\Services\Shared\Ministry\MinistryApplicationService;

/**
 * The applications of members who want to join the media ministry.
 */
class MediaApplicationService extends MinistryApplicationService
{
    public function role(): string
    {
        return 'MEDIA';
    }
}
