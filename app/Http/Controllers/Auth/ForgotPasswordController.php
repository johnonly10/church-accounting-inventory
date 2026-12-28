<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Services\Auth\AccountService;
use App\Http\Services\Leader\ImageService;

class ForgotPasswordController extends Controller
{
    public function __construct(private AccountService $accountService, private ImageService $imageService) {}

    public function create()
    {
        return view('auth.forgot-password', $this->imageService->getAuthImages());
    }

    public function store(ForgotPasswordRequest $request)
    {
        $this->accountService->sendResetLink($request->validated('email'));

        // The same answer for every address, so nobody can find out who has an account here.
        return back()->with('status', 'If this email address has an account, a link is on its way. Nothing in a few minutes? Please look in your spam folder, or try again.');
    }
}
