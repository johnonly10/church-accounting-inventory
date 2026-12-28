<?php

namespace App\Http\Controllers\Media;

use App\Http\Controllers\Shared\Ministry\MinistryApplicationController;
use App\Http\Services\Media\MediaApplicationService;

class MediaApplicationController extends MinistryApplicationController
{
    public function __construct(MediaApplicationService $applicationService)
    {
        parent::__construct($applicationService);
    }
}
