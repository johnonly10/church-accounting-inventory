<?php

namespace App\Http\Controllers\Dance;

use App\Http\Controllers\Shared\Ministry\MinistryMemberController;
use App\Http\Services\Dance\DanceMemberService;

class DanceMemberController extends MinistryMemberController
{
    public function __construct(DanceMemberService $memberService)
    {
        parent::__construct($memberService);
    }
}
