<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Report\ReportFilterRequest;
use App\Http\Services\Staff\FinanceReportService;

class FinanceReportController extends Controller
{
    public function __construct(private FinanceReportService $financeReportService) {}

    public function index(ReportFilterRequest $request)
    {
        $filters = $request->filters();
        $financeRecords = $this->financeReportService->combined($filters)->paginate(25)->appends($request->linkQuery());

        return view('staff.reports.finance.index', compact('filters', 'financeRecords') + $this->financeReportService->totals($filters));
    }
}
