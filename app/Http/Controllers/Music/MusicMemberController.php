<?php

namespace App\Http\Controllers\Music;

use App\Http\Controllers\Shared\Ministry\MinistryMemberController;
use App\Http\Services\Music\MusicMemberService;

class MusicMemberController extends MinistryMemberController
{
    public function __construct(MusicMemberService $memberService)
    {
        parent::__construct($memberService);
    }
}
