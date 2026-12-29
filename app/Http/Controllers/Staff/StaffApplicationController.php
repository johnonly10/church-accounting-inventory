<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Shared\Ministry\MinistryApplicationController;
use App\Http\Services\Staff\StaffApplicationService;

// Applications to the Finance Ministry, which the staff manage
class StaffApplicationController extends MinistryApplicationController
{
    public function __construct(StaffApplicationService $applicationService)
    {
        parent::__construct($applicationService);
    }
}
