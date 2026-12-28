<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\TwoFactorCodeRequest;
use App\Http\Services\Auth\LoginService;
use App\Http\Services\Auth\TwoFactorService;
use App\Http\Services\Leader\ImageService;

/**
 * The second step of signing in.
 */
class TwoFactorChallengeController extends Controller
{
    public function __construct(private TwoFactorService $twoFactor, private LoginService $loginService, private ImageService $imageService) {}

    public function create()
    {
        return $this->twoFactor->pendingUser()
            ? view('auth.two-factor-challenge', $this->imageService->getAuthImages())
            : $this->startAgain();
    }

    public function store(TwoFactorCodeRequest $request)
    {
        if (!$user = $this->twoFactor->pendingUser()) {
            return $this->startAgain();
        }

        if ($error = $this->twoFactor->check($user, $request->validated('code'))) {
            return back()->withErrors(['code' => $error]);
        }

        return redirect()->to($this->loginService->finish($user));
    }

    private function startAgain()
    {
        return redirect()->route('login')->with('status', 'Please sign in again.');
    }
}
