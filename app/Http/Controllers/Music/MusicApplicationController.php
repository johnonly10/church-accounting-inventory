<?php

namespace App\Http\Controllers\Music;

use App\Http\Controllers\Shared\Ministry\MinistryApplicationController;
use App\Http\Services\Music\MusicApplicationService;

class MusicApplicationController extends MinistryApplicationController
{
    public function __construct(MusicApplicationService $applicationService)
    {
        parent::__construct($applicationService);
    }
}
