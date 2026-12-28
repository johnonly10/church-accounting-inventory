<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Http\Services\Guest\HomeService;

class HomeController extends Controller
{
    public function __construct(private HomeService $homeService) {}

    public function index()
    {
        return view('guest.home', $this->homeService->data());
    }
}
