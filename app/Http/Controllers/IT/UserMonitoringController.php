<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Http\Services\IT\UserMonitoringService;
use Illuminate\Http\Request;

class UserMonitoringController extends Controller
{
    public function __invoke(Request $request, UserMonitoringService $users)
    {
        return view('it.users', ['users' => $users->paginate($request)]);
    }
}
