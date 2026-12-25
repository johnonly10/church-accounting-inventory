<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Report\ReportFilterRequest;
use App\Http\Services\Staff\CategoryService;
use App\Http\Services\Staff\FinanceReportService;

class ExpenseReportController extends Controller
{
    public function __construct(private FinanceReportService $financeReportService, private CategoryService $categoryService) {}

    public function index(ReportFilterRequest $request)
    {
        $filters = $request->filters();
        $categories = $this->categoryService->options();
        $expenses = $this->financeReportService->expenses($filters)->paginate(25)->appends($request->linkQuery());
        $grandTotal = $this->financeReportService->expenses($filters)->sum('expenses.amount');

        return view('staff.reports.expenses.index', compact('filters', 'categories', 'expenses', 'grandTotal'));
    }
}
