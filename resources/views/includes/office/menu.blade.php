@php
    $user = auth()->user();
    $profileImage = $user->photoUrl() ?? asset('storage/Profile/default.jpg');
@endphp

<div class="header_iner d-flex justify-content-between align-items-center">
    <button type="button" class="sidebar_icon staff-menu-open d-lg-none" aria-label="Open the menu" aria-expanded="false" aria-controls="office-menu">
        <i class="fas fa-bars" aria-hidden="true"></i>
    </button>

    <button type="button" class="staff-menu-toggle d-none d-lg-inline-flex" title="Hide or show the menu"
        aria-label="Hide or show the menu">
        <i class="fas fa-bars"></i>
    </button>

    <div class="staff-bell"><x-notifications.bell /></div>

    <div class="profile_info staff-profile" tabindex="0" aria-label="Account menu">
        <span class="staff-profile__text">
            <strong>{{ $user->name }}</strong>
            <small>{{ $user->roleLabel() }}</small>
        </span>
        <img src="{{ $profileImage }}" alt="{{ $user->name }}'s profile picture" class="profile-image">

        <div class="profile_info_iner">
            <div class="profile_info_details">
                @if (in_array($user->roletype, \App\Models\User::OFFICE_ROLES, true))
                    <a href="{{ route('profile.index') }}"><i class="fas fa-user"></i> My Profile</a>
                    <a href="{{ route('security.index') }}"><i class="fas fa-lock"></i> Security</a>
                    <form method="POST" action="{{ route('logout') }}" data-confirm="Log out?" data-confirm-button="Log out">
                        @csrf
                        <button type="submit"><i class="fas fa-right-from-bracket"></i> Log Out</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
