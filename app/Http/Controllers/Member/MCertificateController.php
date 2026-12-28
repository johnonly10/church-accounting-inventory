<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Services\Member\CertificateService;
use App\Models\Member\PepsolCertificate;
use Illuminate\Http\Request;

class MCertificateController extends Controller
{
    public function __construct(private CertificateService $certificateService) {}

    public function show(Request $request, PepsolCertificate $certificate)
    {
        abort_unless($certificate->user_id === $request->user()->id, 404);

        return $this->certificateService->pdf($certificate, $request->boolean('download'));
    }
}
