<?php

namespace App\Http\Services\Ushering;

use App\Http\Services\Shared\Ministry\MinistryMemberService;

class UsheringMemberService extends MinistryMemberService
{
    public function role(): string
    {
        return 'USHERING';
    }
}
