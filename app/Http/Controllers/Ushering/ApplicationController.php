<?php

namespace App\Http\Controllers\Ushering;

use App\Http\Controllers\Shared\Ministry\MinistryApplicationController;
use App\Http\Services\Ushering\ApplicationService;

class ApplicationController extends MinistryApplicationController
{
    public function __construct(ApplicationService $applicationService)
    {
        parent::__construct($applicationService);
    }
}
