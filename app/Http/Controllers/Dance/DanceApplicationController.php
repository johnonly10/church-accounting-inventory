<?php

namespace App\Http\Controllers\Dance;

use App\Http\Controllers\Shared\Ministry\MinistryApplicationController;
use App\Http\Services\Dance\DanceApplicationService;

class DanceApplicationController extends MinistryApplicationController
{
    public function __construct(DanceApplicationService $applicationService)
    {
        parent::__construct($applicationService);
    }
}
