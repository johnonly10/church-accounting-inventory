@php
    // The one list of public links, for the phone menu and the menu bar.
    $links = [
        ['label' => 'Home', 'route' => 'home', 'icon' => 'fa-home', 'current' => request()->routeIs('home')],
        ['label' => 'Pepsol', 'route' => 'pepsol.index', 'icon' => 'fa-info-circle', 'current' => request()->routeIs('pepsol.*')],
        ['label' => 'Events', 'route' => 'events.index', 'icon' => 'fa-users', 'current' => request()->routeIs('events.*')],
        ['label' => 'About', 'route' => 'about', 'icon' => 'fa-info-circle', 'current' => request()->routeIs('about')],
        ['label' => 'Contact', 'route' => 'contact.index', 'icon' => 'fa-envelope', 'current' => request()->routeIs('contact.index')],
    ];
@endphp

<div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-header">
        <div class="mobile-menu-logo">
            <x-shared.logo />
        </div>
        <button class="mobile-menu-close" id="mobileMenuClose" aria-label="Close menu">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="mobile-menu-content">
        <div class="mobile-quick-actions">
            <a href="{{ route('search') }}" class="mobile-quick-action" data-search-open>
                <i class="fas fa-search"></i>
                <span>Search</span>
            </a>
        </div>

        <div class="mobile-nav-section">
            <div class="mobile-nav-title">Menu</div>
            <div class="mobile-nav-links">
                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}" @class(['mobile-nav-link', 'active' => $link['current']])>
                        <i class="fas {{ $link['icon'] }}"></i>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        @auth
            <div class="mobile-nav-section">
                <div class="mobile-nav-title">Account</div>
                <div class="mobile-nav-links">
                    <x-navigation.account-button />
                </div>
            </div>
        @endauth
    </div>

    <div class="mobile-action-buttons">
        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="mobile-action-btn secondary"
                    style="width: 100%; border: none; cursor: pointer;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="mobile-action-btn primary">
                <i class="fas fa-sign-in-alt"></i>
                <span>Sign In</span>
            </a>
        @endauth
    </div>
</div>

<nav class="navbar" role="navigation" aria-label="Main navigation">
    <div class="nav-left">
        <div class="logo-container">
            <a href="{{ route('home') }}" class="logo-link">
                <x-shared.logo class="logo-img" />
            </a>
        </div>
    </div>

    <div class="nav-center" id="navMenu">
        @foreach ($links as $link)
            <a href="{{ route($link['route']) }}" @class(['nav-link', 'active' => $link['current']])
                @if ($link['current']) aria-current="page" @endif>
                <i class="fas {{ $link['icon'] }}"></i>
                {{ $link['label'] }}
            </a>
        @endforeach
    </div>

    <div class="nav-right">
        <a href="{{ route('search') }}" class="icon-button" data-tooltip="Search" aria-label="Search" data-search-open>
            <i class="fas fa-search"></i>
        </a>

        @auth
            <x-navigation.account-button />
        @else
            <a href="{{ route('login') }}" class="cta-button" aria-label="Sign in to your account">
                <i class="fas fa-user"></i>
                <span>Sign In</span>
            </a>
        @endauth
    </div>

    <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle navigation menu" aria-expanded="false">
        <i class="fas fa-bars"></i>
    </button>
</nav>
