<?php

namespace App\Http\Controllers\Posterity;

use App\Http\Controllers\Shared\Ministry\MinistryApplicationController;
use App\Http\Services\Posterity\PosterityApplicationService;

class PosterityApplicationController extends MinistryApplicationController
{
    public function __construct(PosterityApplicationService $applicationService)
    {
        parent::__construct($applicationService);
    }
}
