@extends('layouts.guest')

@section('body-class', 'lp-body')

@push('styles')
    @vite('resources/css/pages/auth-forgot-password.css')
@endpush

@section('content')
    <x-auth.card title="One more step" :background="$bgPath ?? null"
        subtitle="Type the 6-digit code from your authenticator app. No phone with you? Use one of your recovery codes.">
        <form method="POST" action="{{ route('two-factor.check') }}" novalidate>
            @csrf

            <x-auth.field name="code" label="Code" icon="fa-shield-halved"
                autofocus autocomplete="one-time-code" maxlength="50" placeholder="123456" />

            <button type="submit" class="lp-btn-submit" id="submitBtn">
                <span class="lp-btn-text">Sign in</span>
                <div class="lp-spinner" aria-hidden="true"></div>
            </button>

            <div class="lp-footer-row">
                <span>Lost both?</span>
                <span>Please ask the person who takes care of the website.</span>
            </div>
        </form>
    </x-auth.card>
@endsection
