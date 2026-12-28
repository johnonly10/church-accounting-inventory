{{-- The page around a sign-in form: church photo, card and heading --}}
@props(['title', 'subtitle', 'background' => null])

@push('styles')
    @vite(['resources/css/base/fonts-auth.css', 'resources/css/pages/auth.css', 'resources/css/pages/auth-phone.css'])
@endpush

@push('scripts')
    @vite('resources/js/pages/auth.js')
@endpush

<div class="lp-bg" aria-hidden="true"
    style="{{ $background ? "background-image: url('" . asset($background) . "')" : 'background: linear-gradient(135deg, #1a1625 0%, #2e2840 100%)' }}"></div>
<div class="lp-mesh" aria-hidden="true"></div>
<div class="lp-grain" aria-hidden="true"></div>

<div id="lp-page">
    {{-- Phones only, see auth-phone.css --}}
    <div class="lp-phone-brand">
        <x-shared.logo class="lp-phone-logo" />
        <p class="lp-phone-name">Emmanuel World Mission Church</p>
    </div>

    <div class="lp-card">
        {{ $before ?? '' }}
        <h1 class="lp-card-title">{{ $title }}</h1>
        <p class="lp-card-sub">{{ $subtitle }}</p>

        {{ $slot }}
    </div>
</div>
