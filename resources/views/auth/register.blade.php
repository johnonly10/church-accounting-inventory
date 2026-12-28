@extends('layouts.guest')

@section('body-class', 'lp-body')

@push('styles')
    @vite('resources/css/pages/auth-register.css')
@endpush

@section('content')
    <x-auth.card title="Create Account" subtitle="Join our community and connect with our church family." :background="$bgPath ?? null">
        @if (session('status'))
            <div class="lp-status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}" id="registerForm" novalidate
            aria-label="Create an account">
            @csrf

            <x-auth.field name="name" label="Full Name" icon="fa-user"
                autofocus autocomplete="name" placeholder="Your full name" />

            <x-auth.field name="email" label="Email Address" icon="fa-envelope" type="email"
                autocomplete="email" placeholder="you@example.com" />

            <x-auth.field name="password" label="Password" icon="fa-lock" type="password"
                autocomplete="new-password" placeholder="Enter your password" />

            <x-auth.field name="password_confirmation" label="Confirm Password" icon="fa-lock" type="password" toggle="confirm password"
                autocomplete="new-password" placeholder="Confirm your password" />

            <div class="lp-field">
                <label for="privacy" style="display: flex; gap: 10px; align-items: flex-start; cursor: pointer; line-height: 1.5;">
                    <input type="checkbox" id="privacy" name="privacy" value="1" required @checked(old('privacy'))
                        style="appearance: auto; flex: none; width: 20px; height: 20px; min-height: 0; margin: 2px 0 0; padding: 0; accent-color: #4f46e5;">
                    <span>I have read the <a href="{{ route('privacy') }}" target="_blank" class="lp-link">Privacy Policy</a> and agree that the church
                        uses my details as it says there, and I accept the <a href="{{ route('terms') }}" target="_blank" class="lp-link">Terms and Conditions</a>.</span>
                </label>
                @error('privacy')
                    <div class="lp-field-error" role="alert">
                        <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="lp-btn-submit" id="submitBtn">
                <span class="lp-btn-text">Create Account</span>
                <div class="lp-spinner" aria-hidden="true"></div>
            </button>

            <div class="lp-footer-row">
                <span>Already have an account?</span>
                <a href="{{ route('login') }}" class="lp-link">Sign in</a>
            </div>
        </form>
    </x-auth.card>
@endsection
