<?php

namespace App\Http\Services\Posterity;

use App\Http\Services\Shared\Ministry\MinistryMemberService;

class PosterityMemberService extends MinistryMemberService
{
    public function role(): string
    {
        return 'POSTERITY';
    }
}
