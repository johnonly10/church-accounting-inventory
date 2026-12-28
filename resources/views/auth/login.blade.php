@extends('layouts.guest')

@section('body-class', 'lp-body')

@push('styles')
    @vite('resources/css/pages/auth-login.css')
@endpush

@section('content')
    <x-auth.card title="Sign In" subtitle="Welcome back — good to see you again." :background="$bgPath ?? null">
        <x-slot:before>
            @if (session('status'))
                <div class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-100">
                    {{ session('status') }}
                </div>
            @endif
        </x-slot>

        <a href="{{ route('login.google') }}" class="lp-btn-google" aria-label="Continue with your Google account">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4"
                    d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                <path fill="#34A853"
                    d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                <path fill="#FBBC05"
                    d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
                <path fill="#EA4335"
                    d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
            </svg>
            Continue with Google
        </a>

        <p style="margin: 10px 0 0; color: rgba(255, 255, 255, .85); font-size: 14px; line-height: 1.5; text-align: center;">New here? With Google you also accept the
            <a href="{{ route('terms') }}" class="lp-link">Terms</a> and the <a href="{{ route('privacy') }}" class="lp-link">Privacy Policy</a>.</p>

        @error('google')
            <div class="lp-google-error" role="alert">
                <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
                {{ $message }}
            </div>
        @enderror

        <div class="lp-divider" role="separator">
            <div class="lp-divider-line"></div>
            <span class="lp-divider-text">or use email</span>
            <div class="lp-divider-line"></div>
        </div>

        <form method="POST" action="{{ route('login.submit') }}" id="loginForm" novalidate
            aria-label="Sign in with email and password">
            @csrf

            <x-auth.field name="email" label="Email Address" icon="fa-envelope" type="email"
                autofocus autocomplete="email" placeholder="you@example.com" />

            <x-auth.field name="password" label="Password" icon="fa-lock" type="password"
                autocomplete="current-password" placeholder="Enter your password" style="padding-right: 54px;" />

            <div class="lp-forgot-row">
                <a href="{{ route('password.request') }}" class="lp-forgot-link">Forgot your password?</a>
            </div>
            <button type="submit" class="lp-btn-submit" id="submitBtn">
                <span class="lp-btn-text">Sign In</span>
                <div class="lp-spinner" aria-hidden="true"></div>
            </button>
        </form>
    </x-auth.card>
@endsection
