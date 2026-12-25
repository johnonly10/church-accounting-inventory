<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\ReportFilterRequest;
use App\Services\FinanceReportService;
use Barryvdh\DomPDF\Facade\Pdf as DomPdf;
use Illuminate\Support\Carbon;

class FinancePDFController extends Controller
{
    public function index(ReportFilterRequest $request, FinanceReportService $reports)
    {
        $filters = $request->filters();
        $method = $filters['payment_method'];

        $pdf = DomPdf::loadView('staff.pdf.finance.index', [
            'financeRecords' => $reports->combined($filters)->get(),
            'selectedPaymentMethod' => $method,
        ] + $reports->totals($filters) + $reports->pdfDetails($filters, $method))->setPaper('a4', 'portrait');

        $filename = 'finance-report_' . Carbon::now('Asia/Manila')->format('Y-m-d_His') . '.pdf';

        return $request->boolean('download') ? $pdf->download($filename) : $pdf->stream($filename);
    }
}
