<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Http\Services\IT\LoginActivityService;
use Illuminate\Http\Request;

class LoginActivityController extends Controller
{
    public function __invoke(Request $request, LoginActivityService $logins)
    {
        return view('it.logins', ['logs' => $logins->paginate($request)]);
    }
}
