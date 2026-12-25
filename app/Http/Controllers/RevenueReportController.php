<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\ReportFilterRequest;
use App\Models\RevenueType;
use App\Services\FinanceReportService;

class RevenueReportController extends Controller
{
    public function index(ReportFilterRequest $request, FinanceReportService $reports)
    {
        $filters = $request->filters();

        return view('staff.reports.revenues.index', [
            'filters' => $filters,
            'revenueTypes' => RevenueType::orderBy('name')->pluck('name', 'id'),
            'revenues' => $reports->revenues($filters)->paginate(25)->appends($request->linkQuery()),
            'grandTotal' => $reports->revenues($filters)->sum('revenues.amount'),
        ]);
    }
}
