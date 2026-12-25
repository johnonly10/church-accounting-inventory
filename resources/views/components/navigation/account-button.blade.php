{{-- "Dashboard" or "Profile" button of a signed-in user --}}
@php
    $isOffice = in_array(auth()->user()->roletype, ['STAFF', 'LEADER', 'PASTOR'], true);
@endphp

<a href="{{ route(auth()->user()->homeRoute()) }}" class="cta-button"
    aria-label="{{ $isOffice ? 'Go to dashboard' : 'Go to profile' }}">
    <i class="fas fa-user-circle"></i>
    <span>{{ $isOffice ? 'Dashboard' : 'Profile' }}</span>
</a>
