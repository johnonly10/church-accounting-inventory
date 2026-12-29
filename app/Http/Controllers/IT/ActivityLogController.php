<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Http\Services\Security\AuditLogger;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function __invoke(Request $request, AuditLogger $audit)
    {
        return view('it.activity', ['logs' => $audit->paginate($request)]);
    }
}
