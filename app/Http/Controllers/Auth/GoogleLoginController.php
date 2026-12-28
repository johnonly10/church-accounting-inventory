<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Services\Auth\AccountService;
use App\Http\Services\Auth\LoginService;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class GoogleLoginController extends Controller
{
    public function __construct(private AccountService $accountService, private LoginService $loginService) {}

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $user = $this->accountService->findOrCreateFromGoogle(Socialite::driver('google')->user());

            return redirect()->to($this->loginService->signIn($user, true));
        } catch (\Throwable $e) {
            // Pressing Cancel at Google is not a problem of the site.
            if (!$request->has('error')) {
                report($e);
            }

            return redirect()->route('login')->withErrors([
                'google' => 'Unable to login with Google. Please try again.',
            ]);
        }
    }
}
