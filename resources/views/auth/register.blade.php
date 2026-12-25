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
