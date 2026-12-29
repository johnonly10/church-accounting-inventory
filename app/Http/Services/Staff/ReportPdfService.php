<?php

namespace App\Http\Services\Staff;

use App\Http\Services\Notifications\SiteNotifier;
use App\Http\Services\Security\AuditLogger;
use App\Models\Staff\Category;
use App\Models\Staff\RevenueType;
use App\Support\Notice;
use Barryvdh\DomPDF\Facade\Pdf as DomPdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ReportPdfService
{
    public function __construct(private FinanceReportService $reports, private AuditLogger $audit, private SiteNotifier $notifier) {}

    public function expenses(array $filters, bool $download)
    {
        $expenses = $this->reports->expenses($filters)->get();
        $method = $filters['paid'];

        return $this->respond('staff.pdf.expenses.index', [
            'expenses' => $expenses,
            'grandTotal' => $expenses->sum('amount'),
            'selectedCategory' => $filters['category_id'] ? Category::withTrashed()->find($filters['category_id']) : null,
            'selectedPaid' => $method,
        ] + $this->reports->pdfDetails($filters, $method), 'expense-reports', $download);
    }

    public function revenues(array $filters, bool $download)
    {
        $revenues = $this->reports->revenues($filters)->get();
        $method = $filters['payment_method'];

        return $this->respond('staff.pdf.revenues.index', [
            'revenues' => $revenues,
            'grandTotal' => $revenues->sum('amount'),
            'selectedType' => $filters['revenue_type_id'] ? RevenueType::withTrashed()->find($filters['revenue_type_id']) : null,
            'selectedPaymentMethod' => $method,
        ] + $this->reports->pdfDetails($filters, $method), 'revenue-reports', $download);
    }

    public function finance(array $filters, bool $download)
    {
        $method = $filters['payment_method'];

        return $this->respond('staff.pdf.finance.index', [
            'financeRecords' => $this->reports->combined($filters)->get(),
            'selectedPaymentMethod' => $method,
        ] + $this->reports->totals($filters) + $this->reports->pdfDetails($filters, $method), 'finance-report', $download);
    }

    private function respond(string $view, array $data, string $name, bool $download)
    {
        $this->audit->log('exported', null, ['report' => $name, 'as' => $download ? 'download' : 'preview']);

        if ($download) {
            $this->notifier->tellPermission('finance.notify', new Notice('finance', 'A finance report was downloaded', Auth::user()->name . ' downloaded a ' . str_replace(['-', 'reports'], [' ', 'report'], $name) . '.', route('staff.finance-reports.index', absolute: false), "report.{$name}"), Auth::user());
        }

        $pdf = DomPdf::loadView($view, $data)->setPaper('a4', 'portrait');
        $filename = $name . '_' . Carbon::now('Asia/Manila')->format('Y-m-d_His') . '.pdf';

        return $download ? $pdf->download($filename) : $pdf->stream($filename);
    }
}
