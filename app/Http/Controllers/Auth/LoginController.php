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
        $error = $this->loginService->attempt($request->validated(), $request->boolean('remember'), $request->ip());

        if ($error) {
            return back()->withErrors(['email' => $error])->withInput($request->except('password'));
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
