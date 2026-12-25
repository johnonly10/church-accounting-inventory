<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\ReportFilterRequest;
use App\Services\FinanceReportService;

class FinanceReportController extends Controller
{
    public function index(ReportFilterRequest $request, FinanceReportService $reports)
    {
        $filters = $request->filters();

        return view('staff.reports.finance.index', [
            'filters' => $filters,
            'financeRecords' => $reports->combined($filters)->paginate(25)->appends($request->linkQuery()),
        ] + $reports->totals($filters));
    }
}
