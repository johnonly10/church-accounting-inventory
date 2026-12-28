{{-- The signed-in person's picture in the menu bar, with a dropdown --}}
@php
    $user = auth()->user();
@endphp

<div class="nav-account" id="navAccount">
    <button type="button" class="nav-account__button" id="navAccountButton" aria-expanded="false" aria-controls="navAccountPanel"
        aria-label="Account of {{ $user->name }}">
        <x-navigation.avatar :$user />
        <i class="fas fa-chevron-down" aria-hidden="true"></i>
    </button>

    <div class="nav-panel" id="navAccountPanel">
        <x-navigation.account-panel />
    </div>
</div>
