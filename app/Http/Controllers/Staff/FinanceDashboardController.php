<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Services\Staff\FinanceDashboardService;
use Illuminate\Http\Request;

class FinanceDashboardController extends Controller
{
    public function __construct(private FinanceDashboardService $financeDashboardService) {}

    public function index(Request $request)
    {
        $period = $request->query('period');

        return view('staff.dashboard.finance.index', $this->financeDashboardService->summary(is_string($period) ? $period : null));
    }
}
