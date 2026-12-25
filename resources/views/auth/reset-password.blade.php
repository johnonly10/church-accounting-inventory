@extends('layouts.guest')

@section('body-class', 'lp-body')

@push('styles')
    @vite('resources/css/pages/auth-reset-password.css')
@endpush

@section('content')
    <x-auth.card title="Set new password" subtitle="Create a new password for your account." :background="$bgPath ?? null">
        @if ($errors->any())
            <div class="lp-alert lp-alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('status'))
            <div class="lp-alert lp-alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-5" id="resetForm" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

            @if ($email ?? old('email'))
                <div class="lp-field">
                    <label>
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                        Email
                    </label>
                    <div class="lp-field-wrap">
                        <input type="text" value="{{ $email ?? old('email') }}" disabled>
                    </div>
                    @error('email')
                        <div class="lp-field-error" role="alert">
                            <i class="fas fa-circle-exclamation" aria-hidden="true"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
            @endif

            <x-auth.field name="password" label="New Password" icon="fa-lock" type="password"
                autofocus autocomplete="new-password" placeholder="••••••••" />

            <x-auth.field name="password_confirmation" label="Confirm New Password" icon="fa-lock" type="password"
                toggle="confirm password" autocomplete="new-password" placeholder="••••••••" />

            <div class="lp-hint">
                <strong>Password requirements:</strong>
                <ul class="lp-list">
                    <li>At least 8 characters</li>
                    <li>Use a mix of letters, numbers, and symbols</li>
                </ul>
            </div>

            <button type="submit" class="lp-btn-submit">
                Reset password
            </button>

            <div class="lp-footer-row">
                <span>Remember your password?</span>
                <a href="{{ route('login') }}" class="lp-link">Back to login</a>
            </div>
        </form>

        <div class="lp-hint" style="margin-top: 18px;">
            <div>Make sure your new password is strong and unique.</div>
            <div style="margin-top: 6px;">Consider using a password manager for better security.</div>
        </div>
    </x-auth.card>
@endsection
