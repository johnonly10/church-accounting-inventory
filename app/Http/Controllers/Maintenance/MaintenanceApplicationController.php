<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Shared\Ministry\MinistryApplicationController;
use App\Http\Services\Maintenance\MaintenanceApplicationService;

class MaintenanceApplicationController extends MinistryApplicationController
{
    public function __construct(MaintenanceApplicationService $applicationService)
    {
        parent::__construct($applicationService);
    }
}
