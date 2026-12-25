<?php

namespace App\Http\Controllers\Ushering;

use App\Http\Controllers\Shared\Ministry\MinistryMemberController;
use App\Http\Services\Ushering\UsheringMemberService;

class UsheringMemberController extends MinistryMemberController
{
    public function __construct(UsheringMemberService $memberService)
    {
        parent::__construct($memberService);
    }
}
