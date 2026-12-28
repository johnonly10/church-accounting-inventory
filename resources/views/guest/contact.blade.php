@extends('layouts.guest')

@include('includes.guest.popups')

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
    @vite('resources/css/pages/contact.css')
@endpush
