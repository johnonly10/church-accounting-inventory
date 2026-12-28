<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Report\ReportFilterRequest;
use App\Http\Services\Staff\FinanceReportService;
use App\Http\Services\Staff\RevenueTypeService;

class RevenueReportController extends Controller
{
    public function __construct(private FinanceReportService $financeReportService, private RevenueTypeService $revenueTypeService) {}

    public function index(ReportFilterRequest $request)
    {
        $filters = $request->filters();
        $revenueTypes = $this->revenueTypeService->options();
        $revenues = $this->financeReportService->revenues($filters)->paginate(25)->appends($request->linkQuery());
        $grandTotal = $this->financeReportService->revenues($filters)->sum('revenues.amount');

        return view('staff.reports.revenues.index', compact('filters', 'revenueTypes', 'revenues', 'grandTotal'));
    }
}
