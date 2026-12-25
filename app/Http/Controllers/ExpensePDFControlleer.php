<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\ReportFilterRequest;
use App\Models\Category;
use App\Services\FinanceReportService;
use Barryvdh\DomPDF\Facade\Pdf as DomPdf;
use Illuminate\Support\Carbon;

class ExpensePDFControlleer extends Controller
{
    public function index(ReportFilterRequest $request, FinanceReportService $reports)
    {
        $filters = $request->filters();
        $expenses = $reports->expenses($filters)->get();
        $method = $filters['paid'];

        $pdf = DomPdf::loadView('staff.pdf.expenses.index', [
            'expenses' => $expenses,
            'grandTotal' => $expenses->sum('amount'),
            'selectedCategory' => $filters['category_id'] ? Category::withTrashed()->find($filters['category_id']) : null,
            'selectedPaid' => $method,
        ] + $reports->pdfDetails($filters, $method))->setPaper('a4', 'portrait');

        $filename = 'expense-reports_' . Carbon::now('Asia/Manila')->format('Y-m-d_His') . '.pdf';

        return $request->boolean('download') ? $pdf->download($filename) : $pdf->stream($filename);
    }
}
