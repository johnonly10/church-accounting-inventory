<?php

namespace App\Http\Services\Dance;

use App\Http\Services\Shared\Ministry\MinistryMemberService;

class DanceMemberService extends MinistryMemberService
{
    public function role(): string
    {
        return 'DANCE';
    }
}
