<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Report\ReportFilterRequest;
use App\Http\Services\Staff\ReportPdfService;

class RevenuePDFController extends Controller
{
    public function __construct(private ReportPdfService $reportPdfService) {}

    public function index(ReportFilterRequest $request)
    {
        return $this->reportPdfService->revenues($request->filters(), $request->boolean('download'));
    }
}
