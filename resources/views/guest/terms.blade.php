@extends('layouts.guest')

@section('content')
    <x-hero-section title="Terms of Use" :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Terms of Use']]" />

    <section style="background: #fff;">
        <div class="legal">
            <p>These terms apply when you use the {{ config('church.name') }} website. By using it, you agree to them.</p>

            <h2>Using this website</h2>
            <p>You may browse the site, read the Pepsol lessons and share links to them for personal, family and
                church use. Please do not misuse the site, try to access accounts or areas that are not yours, or disrupt it for
                others.</p>

            <h2>Your account</h2>
            <p>Some features, such as lesson progress and quizzes, need an account. Give accurate information, keep
                your password private, and tell us if you think someone else has used your account. We may suspend accounts that
                are misused.</p>

            <h2>Content</h2>
            <p>The text, lessons, images and logo on this site belong to {{ config('church.name') }} or to their
                respective owners. Please ask us before republishing them or using them commercially.</p>

            <h2>Links to other sites</h2>
            <p>We link to services such as Facebook. We do not control them, and their own terms apply.</p>

            <h2>Accuracy</h2>
            <p>We try to keep the site correct and available, but schedules can change and errors can happen. Please
                confirm important details with us before you rely on them.</p>

            <h2>Changes and questions</h2>
            <p>We may update these terms, and the current version will always be on this page. For questions, see our
                <a href="{{ route('contact.index') }}">contact page</a>. Our
                <a href="{{ route('privacy') }}">privacy policy</a> explains how we handle
                personal information.</p>
        </div>
    </section>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/legal.css') }}?v={{ @filemtime(public_path('css/legal.css')) }}">
@endpush
