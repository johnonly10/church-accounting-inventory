@php
    // Links for the menu bar and the phone menu
    $links = [
        ['label' => 'Home', 'route' => 'home', 'icon' => 'fa-home', 'current' => request()->routeIs('home')],
        ['label' => 'Pepsol', 'route' => 'pepsol.index', 'icon' => 'fa-book-open', 'current' => request()->routeIs('pepsol.*')],
        ['label' => 'Events', 'route' => 'events.index', 'icon' => 'fa-users', 'current' => request()->routeIs('events.*')],
        ['label' => 'About', 'route' => 'about', 'icon' => 'fa-info-circle', 'current' => request()->routeIs('about')],
        ['label' => 'Contact', 'route' => 'contact.index', 'icon' => 'fa-envelope', 'current' => request()->routeIs('contact.index')],
    ];
@endphp

{{-- navbar.js watches this line to change the menu bar --}}
<span class="nav-top" id="navTop" aria-hidden="true"></span>

<header class="navbar" id="navbar" data-office="profile support announcements {{ auth()->user()?->worksInOffice() ? 'notifications ' : '' }}{{ strtolower(implode(' ', \App\Models\User::OFFICE_ROLES)) }}">
    <div class="nav-bar">
        <a href="{{ route('home') }}" class="nav-logo" aria-label="{{ config('app.name') }}, home page">
            <x-shared.logo class="nav-logo__img" />
        </a>

        <nav class="nav-links" id="navLinks" aria-label="Main navigation">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" class="nav-link" @if ($link['current']) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach
            <span class="nav-line" id="navLine" aria-hidden="true"></span>
        </nav>

        <div class="nav-actions">
            <a href="{{ route('search') }}" class="nav-icon" aria-label="Search" data-search-open>
                <i class="fas fa-search" aria-hidden="true"></i>
            </a>

            @auth
                <x-notifications.bell />
                <x-navigation.account-menu />
            @else
                <a href="{{ route('login') }}" class="nav-signin">Sign In</a>
            @endauth

            <button type="button" class="nav-icon nav-toggle" id="navToggle" aria-label="Open menu" aria-haspopup="dialog"
                aria-expanded="false" aria-controls="navDrawer">
                <span class="nav-burger" aria-hidden="true"></span>
            </button>
        </div>
    </div>
</header>

{{-- Phone menu --}}
<dialog class="nav-drawer" id="navDrawer" aria-label="Menu">
    <div class="nav-drawer__top">
        <a href="{{ route('home') }}" class="nav-logo" aria-label="{{ config('app.name') }}, home page">
            <x-shared.logo class="nav-logo__img" />
        </a>
        <button type="button" class="nav-icon" id="navClose" aria-label="Close menu">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>

    <nav class="nav-drawer__links" aria-label="Main navigation">
        @foreach ($links as $link)
            <a href="{{ route($link['route']) }}" class="nav-drawer__link" style="--step: {{ $loop->index }}"
                @if ($link['current']) aria-current="page" @endif>
                <i class="fas {{ $link['icon'] }}" aria-hidden="true"></i>{{ $link['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="nav-drawer__account">
        @auth
            <x-navigation.account-panel />
        @else
            <a href="{{ route('login') }}" class="nav-signin">Sign In</a>
        @endauth
    </div>
</dialog>
