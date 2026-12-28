<?php

namespace App\Http\Controllers\Pastor;

use App\Http\Controllers\Controller;
use App\Http\Services\Security\AuditLogger;
use Illuminate\Http\Request;

/**
 * Pastors read the audit log. There is no way to change it from the site.
 */
class PAuditLogController extends Controller
{
    public function __construct(private AuditLogger $audit) {}

    public function __invoke(Request $request)
    {
        return view('pastor.activity.index', ['logs' => $this->audit->paginate($request)]);
    }
}
