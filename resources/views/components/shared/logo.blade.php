{{-- Uses the small picture (7 KB instead of 730 KB) --}}
<img src="{{ asset('Images/Default/logo-small.webp') }}"
    srcset="{{ asset('Images/Default/logo-tiny.webp') }} 128w, {{ asset('Images/Default/logo-small.webp') }} 288w" sizes="64px"
    width="288" height="224" alt="{{ config('app.name') }} Logo"
    {{ $attributes }}>
