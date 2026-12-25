@props([
    'title' => '',
    'route' => '#',
    'icon' => 'fas fa-circle',
    'hasArrow' => false,
    'current' => false,
])

<li>
    <a href="{{ $route }}" class="{{ $hasArrow ? 'has-arrow' : '' }}" title="{{ $title }}"
        @if ($hasArrow) aria-expanded="false" @endif
        @if ($current) data-current="true" aria-current="page" @endif>
        <div class="nav_icon_small">
            <i class="{{ $icon }}"></i>
        </div>
        <div class="nav_title">
            <span>{{ $title }}</span>
        </div>
    </a>
    @if ($hasArrow)
        <ul>
            {{ $slot }}
        </ul>
    @endif
</li>
