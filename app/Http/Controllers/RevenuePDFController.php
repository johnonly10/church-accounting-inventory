<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\ReportFilterRequest;
use App\Models\RevenueType;
use App\Services\FinanceReportService;
use Barryvdh\DomPDF\Facade\Pdf as DomPdf;
use Illuminate\Support\Carbon;

class RevenuePDFController extends Controller
{
    public function index(ReportFilterRequest $request, FinanceReportService $reports)
    {
        $filters = $request->filters();
        $revenues = $reports->revenues($filters)->get();
        $method = $filters['payment_method'];

        $pdf = DomPdf::loadView('staff.pdf.revenues.index', [
            'revenues' => $revenues,
            'grandTotal' => $revenues->sum('amount'),
            'selectedType' => $filters['revenue_type_id'] ? RevenueType::withTrashed()->find($filters['revenue_type_id']) : null,
            'selectedPaymentMethod' => $method,
        ] + $reports->pdfDetails($filters, $method))->setPaper('a4', 'portrait');

        $filename = 'revenue-reports_' . Carbon::now('Asia/Manila')->format('Y-m-d_His') . '.pdf';

        return $request->boolean('download') ? $pdf->download($filename) : $pdf->stream($filename);
    }
}
