{{-- Fonts and stylesheet shared by every guest PEPSOL page. Include inside @push('styles'). --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400..800&display=swap">
<link rel="stylesheet"
    href="{{ asset('css/pepsol/index.css') }}?v={{ @filemtime(public_path('css/pepsol/index.css')) }}">
