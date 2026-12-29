<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Http\Services\IT\SystemMonitoringService;

class SystemMonitoringController extends Controller
{
    public function __invoke(SystemMonitoringService $system)
    {
        return view('it.system', ['health' => $system->health(), 'errorLog' => $system->recentErrors(30)]);
    }
}
