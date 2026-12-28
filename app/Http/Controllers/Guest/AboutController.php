<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('guest.about');
    }
}
