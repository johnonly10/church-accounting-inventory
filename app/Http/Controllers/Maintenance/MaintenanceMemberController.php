<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Shared\Ministry\MinistryMemberController;
use App\Http\Services\Maintenance\MaintenanceMemberService;

class MaintenanceMemberController extends MinistryMemberController
{
    public function __construct(MaintenanceMemberService $memberService)
    {
        parent::__construct($memberService);
    }
}
