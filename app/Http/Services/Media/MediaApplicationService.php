<?php

namespace App\Http\Services\Media;

use App\Http\Services\Shared\Ministry\MinistryApplicationService;

class MediaApplicationService extends MinistryApplicationService
{
    public function role(): string
    {
        return 'MEDIA';
    }
}
