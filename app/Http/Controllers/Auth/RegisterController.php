<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Services\Auth\AccountService;
use App\Http\Services\Leader\ImageService;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function __construct(private AccountService $accountService, private ImageService $imageService) {}

    public function show()
    {
        if (Auth::check()) {
            return redirect()->intended('/');
        }

        return view('auth.register', $this->imageService->getAuthImages());
    }

    public function register(RegisterRequest $request)
    {
        $this->accountService->register($request->validated());

        return redirect()->route('login')->with('status', 'Registration successful. Please log in.');
    }
}
