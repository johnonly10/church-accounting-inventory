<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Services\Leader\DashboardService;

class LDashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService) {}

    public function index()
    {
        return view('leader.dashboard.index', $this->dashboardService->summary());
    }
}
