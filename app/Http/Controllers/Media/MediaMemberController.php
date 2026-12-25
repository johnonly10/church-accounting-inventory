<?php

namespace App\Http\Controllers\Media;

use App\Http\Controllers\Shared\Ministry\MinistryMemberController;
use App\Http\Services\Media\MediaMemberService;

class MediaMemberController extends MinistryMemberController
{
    public function __construct(MediaMemberService $memberService)
    {
        parent::__construct($memberService);
    }
}
