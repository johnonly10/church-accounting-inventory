<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Services\Auth\LoginService;
use App\Http\Services\Leader\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct(private LoginService $loginService, private ImageService $imageService) {}

    public function show()
    {
        if (Auth::check()) {
            return redirect()->intended('/');
        }

        return view('auth.login', $this->imageService->getAuthImages());
    }

    public function login(LoginRequest $request)
    {
        $user = $this->loginService->check($request->validated(), $request->ip());

        if (is_string($user)) {
            return back()->withErrors(['email' => $user])->withInput($request->except('password'));
        }

        return redirect()->to($this->loginService->signIn($user, $request->boolean('remember')));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('toast', 'You are signed out. See you soon!');
    }
}
