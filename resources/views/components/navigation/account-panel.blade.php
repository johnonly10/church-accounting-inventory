{{-- Who is signed in, their pages and the way out. Shown in the menu bar's dropdown and in the phone menu. --}}
@php
    $user = auth()->user();
    $isOffice = in_array($user->roletype, \App\Models\User::OFFICE_ROLES, true);
@endphp

<div class="nav-person">
    <x-navigation.avatar :$user />
    <div class="nav-person__copy">
        <strong>{{ $user->name }}</strong>
        <span>{{ $user->email }}</span>
    </div>
</div>

<div class="nav-panel__links">
    @if ($isOffice)
        <a href="{{ route($user->homeRoute()) }}"><i class="fas fa-th-large" aria-hidden="true"></i>Dashboard</a>
        <a href="{{ route('profile.index') }}"><i class="fas fa-user" aria-hidden="true"></i>My Profile</a>
    @else
        <a href="{{ route($user->homeRoute()) }}"><i class="fas fa-user" aria-hidden="true"></i>My Profile</a>
    @endif

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"><i class="fas fa-arrow-right-from-bracket" aria-hidden="true"></i>Log Out</button>
    </form>
</div>
