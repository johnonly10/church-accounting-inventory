{{-- One legal page: heading, the notice while the church has not approved the text, and the text --}}
@props(['title'])

@push('styles')
    @vite('resources/css/pages/legal.css')
@endpush

<x-hero-section :title="$title" :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => $title]]" />

<section style="background: #fff;">
    <div class="legal">
        @if (config('privacy.effective_date'))
            <p><strong>In effect since:</strong> {{ config('privacy.effective_date') }}</p>
        @else
            <p class="legal-draft" role="note"><strong>Draft.</strong> The church and its adviser still have to check this page. Places marked like
                <x-legal.confirm what="this" /> wait for a fact from the church.</p>
        @endif

        {{ $slot }}

        <hr>
        <p>See also:
            <a href="{{ route('privacy') }}">Privacy Policy</a>,
            <a href="{{ route('terms') }}">Terms and Conditions</a>,
            <a href="{{ route('cookies') }}">Cookie Policy</a>,
            <a href="{{ route('copyright') }}">Copyright Notice</a>,
            <a href="{{ route('guidelines') }}">Community Guidelines</a>,
            <a href="{{ route('privacy-requests.create') }}">Data Privacy Requests</a>.
        </p>
    </div>
</section>
