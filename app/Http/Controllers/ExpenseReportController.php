<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\ReportFilterRequest;
use App\Models\Category;
use App\Services\FinanceReportService;

class ExpenseReportController extends Controller
{
    public function index(ReportFilterRequest $request, FinanceReportService $reports)
    {
        $filters = $request->filters();

        $categories = Category::orderBy('code')->get()
            ->mapWithKeys(fn($category) => [$category->id => $category->code . ' - ' . $category->name]);

        return view('staff.reports.expenses.index', [
            'filters' => $filters,
            'categories' => $categories,
            'expenses' => $reports->expenses($filters)->paginate(25)->appends($request->linkQuery()),
            'grandTotal' => $reports->expenses($filters)->sum('expenses.amount'),
        ]);
    }
}
