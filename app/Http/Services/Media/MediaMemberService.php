<?php

namespace App\Http\Services\Media;

use App\Http\Services\Shared\Ministry\MinistryMemberService;

class MediaMemberService extends MinistryMemberService
{
    public function role(): string
    {
        return 'MEDIA';
    }
}
