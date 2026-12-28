<?php

namespace App\Http\Controllers\Posterity;

use App\Http\Controllers\Shared\Ministry\MinistryMemberController;
use App\Http\Services\Posterity\PosterityMemberService;

class PosterityMemberController extends MinistryMemberController
{
    public function __construct(PosterityMemberService $memberService)
    {
        parent::__construct($memberService);
    }
}
