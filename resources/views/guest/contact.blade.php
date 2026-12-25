@extends('layouts.guest')

@section('content')
    <x-hero-section title="Contact Us" :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Contact Us']]" />

    <section class="section section--white">
        <div class="container">
            <div class="contact-wrapper">
                <div class="card">
                    <h2 class="section-title">Send us a message</h2>

                    <x-sweet-alert entity="Contact Us" />

                    @if (!Auth::check())
                        <div class="login-prompt">
                            <p>Please <a href="{{ route('login') }}">login</a> to send a message.</p>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST" class="form">
                        @csrf

                        <div class="form-group">
                            <label for="name" class="label">Your Name</label>
                            <input type="text" id="name" name="name"
                                class="input @error('name') is-invalid @enderror" placeholder="John Doe"
                                value="{{ old('name', Auth::user()->name ?? '') }}" {{ Auth::check() ? 'readonly' : '' }}>
                            @error('name')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="label">Email Address</label>
                            <input type="email" id="email" name="email"
                                class="input @error('email') is-invalid @enderror" placeholder="john@example.com"
                                value="{{ old('email', Auth::user()->email ?? '') }}" {{ Auth::check() ? 'readonly' : '' }}>
                            @error('email')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="message" class="label">Message</label>
                            <textarea id="message" name="message" rows="5" maxlength="2000" required class="textarea @error('message') is-invalid @enderror"
                                placeholder="Tell us more about your inquiry...">{{ old('message') }}</textarea>
                            @error('message')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn--primary" {{ !Auth::check() ? 'disabled' : '' }}>
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        :root {
            --primary-color: #6366f1;
            --primary-dark: #4f52e0;
            --primary-light: #8183f4;
            --gray-900: #111827;
            --gray-700: #374151;
            --gray-600: #4b5563;
            --gray-300: #d1d5db;
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, .1), 0 4px 6px -4px rgba(0, 0, 0, .1);
            --success-color: #10b981;
            --error-color: #ef4444;
        }

        body {
            margin: 0;
            color: var(--gray-900);
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
        }

        .container {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 16px;
        }

        .section {
            width: 100%;
            padding: 80px 0;
        }

        .section--white {
            background: #fff;
        }

        .section-title {
            margin: 0 0 24px;
            font-weight: 800;
            font-size: 30px;
            color: var(--gray-900);
            text-align: center;
            line-height: 1.3;
        }

        .contact-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            min-width: 0;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            padding: 32px;
            width: 100%;
            max-width: 900px;
            min-width: 0;
        }

        .form {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 24px;
            width: 100%;
        }

        .form-group {
            display: grid;
            gap: 8px;
            width: 100%;
            min-width: 0;
        }

        .label {
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-700);
        }

        .input,
        .textarea {
            box-sizing: border-box;
            width: 100%;
            min-width: 0;
            border: 1px solid var(--gray-300);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 16px;
            font-family: inherit;
            transition: border-color .2s ease, box-shadow .2s ease;
            outline: none;
            color: var(--gray-900) !important;
            -webkit-text-fill-color: var(--gray-900);
            background-color: #fff;
        }

        .input::placeholder,
        .textarea::placeholder {
            color: var(--gray-600);
            opacity: 0.7;
            -webkit-text-fill-color: var(--gray-600);
        }

        .input:-webkit-autofill,
        .input:-webkit-autofill:hover,
        .input:-webkit-autofill:focus,
        .input:-webkit-autofill:active,
        .textarea:-webkit-autofill,
        .textarea:-webkit-autofill:hover,
        .textarea:-webkit-autofill:focus,
        .textarea:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px white inset !important;
            -webkit-text-fill-color: var(--gray-900) !important;
            color: var(--gray-900) !important;
            caret-color: var(--gray-900);
        }

        .input:focus,
        .textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
            color: var(--gray-900) !important;
        }

        .input.is-invalid,
        .textarea.is-invalid {
            border-color: var(--error-color);
        }

        .input:read-only,
        .textarea:read-only {
            background-color: #f3f4f6;
            cursor: not-allowed;
            color: var(--gray-900) !important;
            -webkit-text-fill-color: var(--gray-900);
        }

        .textarea {
            resize: vertical;
            min-height: 140px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 48px;
            border: none;
            cursor: pointer;
            border-radius: 10px;
            font-weight: 700;
            font-size: 16px;
            font-family: inherit;
            padding: 16px 20px;
            transition: transform .2s ease, background-color .2s ease, box-shadow .2s ease;
        }

        .btn--primary {
            background-color: var(--primary-color);
            color: #ffffff;
        }

        .btn--primary:hover:not(:disabled) {
            background-color: var(--primary-dark);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .alert {
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 24px;
        }

        .alert-success {
            background-color: #d1fae5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .alert-error {
            background-color: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .error-message {
            color: var(--error-color);
            font-size: 14px;
            margin-top: 4px;
            overflow-wrap: anywhere;
        }

        .login-prompt {
            background-color: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 24px;
            text-align: center;
        }

        .login-prompt p {
            margin: 0;
            line-height: 1.6;
        }

        .login-prompt a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .login-prompt a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        @media (min-width: 640px) {
            .container {
                padding: 0 24px;
            }
        }

        @media (min-width: 768px) {
            .card {
                padding: 48px;
            }
        }

        @media (min-width: 1024px) {
            .container {
                padding: 0 32px;
                max-width: 1100px;
            }
        }

        @media (max-width: 767px) {
            .section {
                padding: 40px 0;
            }

            .container {
                padding-left: 18px;
                padding-right: 18px;
            }

            .contact-wrapper {
                align-items: stretch;
            }

            .card {
                width: 100%;
                max-width: 100%;
                padding: 24px 20px;
                border-radius: 14px;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.07);
            }

            .section-title {
                font-size: 25px;
                margin-bottom: 22px;
            }

            .form {
                gap: 20px;
            }

            .input,
            .textarea {
                padding: 13px 14px;
                font-size: 16px;
                border-radius: 8px;
            }

            .textarea {
                min-height: 130px;
            }

            .btn {
                min-height: 48px;
                padding: 14px 16px;
            }

            .alert {
                padding: 13px;
                margin-bottom: 18px;
                overflow-wrap: anywhere;
            }

            .login-prompt {
                padding: 14px;
                margin-bottom: 20px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .section {
                padding: 30px 0;
            }

            .container {
                padding-left: 14px;
                padding-right: 14px;
            }

            .card {
                padding: 22px 16px;
                border-radius: 12px;
            }

            .section-title {
                font-size: 23px;
                margin-bottom: 20px;
            }

            .form {
                gap: 18px;
            }

            .form-group {
                gap: 7px;
            }

            .label {
                font-size: 13px;
            }

            .input,
            .textarea {
                padding: 12px;
                font-size: 16px;
            }

            .textarea {
                min-height: 120px;
            }

            .btn {
                width: 100%;
                min-height: 46px;
                font-size: 15px;
            }

            .error-message {
                font-size: 12px;
            }

            .alert {
                font-size: 13px;
            }
        }

        @media (min-width: 481px) and (max-width: 767px) {
            .container {
                padding-left: 22px;
                padding-right: 22px;
            }

            .card {
                max-width: 600px;
                padding: 28px;
            }

            .section-title {
                font-size: 26px;
            }
        }

        @media (min-width: 768px) and (max-width: 1023px) {
            .section {
                padding: 55px 0;
            }

            .container {
                padding-left: 28px;
                padding-right: 28px;
            }

            .card {
                max-width: 760px;
                padding: 36px;
            }

            .section-title {
                font-size: 28px;
            }

            .form {
                gap: 22px;
            }
        }

        @media (min-width: 1024px) and (max-width: 1440px) {
            .container {
                max-width: 1100px;
                padding-left: 30px;
                padding-right: 30px;
            }

            .section {
                padding: 65px 0;
            }

            .card {
                max-width: 900px;
                padding: 42px;
            }
        }

        @media (min-width: 1441px) {
            .container {
                max-width: 1280px;
                padding-left: 32px;
                padding-right: 32px;
            }

            .section {
                padding: 85px 0;
            }

            .card {
                max-width: 950px;
                padding: 50px;
            }
        }

        @media (hover: none) and (pointer: coarse) {

            .input,
            .textarea,
            .btn {
                min-height: 44px;
            }

            .btn:hover:not(:disabled) {
                transform: none;
            }
        }

        @media (max-height: 500px) and (orientation: landscape) {
            .section {
                padding-top: 20px;
                padding-bottom: 20px;
            }

            .card {
                padding: 20px;
            }

            .textarea {
                min-height: 90px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .input,
            .textarea,
            .btn,
            .login-prompt a {
                transition: none;
            }
        }
    </style>
@endpush
