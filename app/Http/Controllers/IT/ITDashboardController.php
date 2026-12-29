<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Http\Services\IT\ITDashboardService;
use App\Http\Services\Security\AuditLogger;
use Illuminate\Http\Request;

class ITDashboardController extends Controller
{
    public function __invoke(Request $request, ITDashboardService $dashboard, AuditLogger $audit)
    {
        return view('it.dashboard', ['logs' => $audit->paginate($request, 10)] + $dashboard->summary());
    }
}
