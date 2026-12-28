@extends('layouts.guest')

@section('body-class', 'lp-body')

@push('styles')
    @vite('resources/css/pages/auth-forgot-password.css')
@endpush

@section('content')
    <x-auth.card title="Reset your password" :background="$bgPath ?? null"
        subtitle="Enter your email and we'll send you instructions to reset your password.">
        @if (session('status'))
            <div class="lp-status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" id="forgotForm" novalidate>
            @csrf

            <x-auth.field name="email" label="Email Address" icon="fa-envelope" type="email"
                autofocus autocomplete="email" placeholder="you@example.com" />

            <button type="submit" class="lp-btn-submit" id="submitBtn">
                <span class="lp-btn-text">Send reset link</span>
                <div class="lp-spinner" aria-hidden="true"></div>
            </button>

            <div class="lp-footer-row">
                <span>Remember your password?</span>
                <a href="{{ route('login') }}" class="lp-link">Back to login</a>
            </div>
        </form>
    </x-auth.card>
@endsection
