<?php

namespace App\Http\Controllers\Pastor;

use App\Http\Controllers\Controller;
use App\Http\Services\Pastor\DashboardService;
use Illuminate\Http\Request;

class PDashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService) {}

    public function index(Request $request)
    {
        return view('pastor.dashboard.index', $this->dashboardService->summary($request->user()));
    }
}
