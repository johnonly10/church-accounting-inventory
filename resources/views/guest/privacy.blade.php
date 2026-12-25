@extends('layouts.guest')

@section('content')
    <x-hero-section title="Privacy Policy" :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Privacy Policy']]" />

    <section style="background: #fff;">
        <div class="legal">
            <p>This page explains what personal information the {{ config('church.name') }} website collects and how
                it is used.</p>

            <h2>What we collect</h2>
            <ul>
                <li>Account details: your name, email address and password. Passwords are stored in hashed form.</li>
                <li>Google sign-in: if you choose it, Google gives us your name and email address.</li>
                <li>Learning activity: the lessons you complete, your quiz answers and your quiz results.</li>
                <li>Messages: what you send us through the site, with your name and email address.</li>
                <li>Technical data: your IP address, browser type and session activity, used to run and protect the site.</li>
            </ul>

            <h2>How we use it</h2>
            <p>We use this information to run your account, show your progress, answer your messages and keep the site
                secure.</p>

            <h2>Cookies</h2>
            <p>The site uses cookies that it needs to work, such as those that keep you signed in and protect forms.</p>

            <h2>Other services</h2>
            <p>Our hosting provider stores the site's data for us. Pages load fonts from Google, which receives your
                IP address when they load. Google also processes your sign-in if you use Google to log in.</p>

            <h2>Your choices</h2>
            <p>You can ask us to show, correct or delete the personal information we hold about you. See our
                <a href="{{ route('contact.index') }}">contact page</a> for ways to reach us. If
                this policy changes, the current version will be on this page.</p>
        </div>
    </section>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/legal.css') }}?v={{ @filemtime(public_path('css/legal.css')) }}">
@endpush
