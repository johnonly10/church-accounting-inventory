@include('includes.guest.seo')

<link rel="preload" as="font" type="font/woff2" crossorigin
    href="{{ Vite::asset('resources/fonts/plus-jakarta-sans-latin.woff2') }}">
<x-shared.styles file="resources/css/layouts/guest.css" />
@vite('resources/js/layouts/guest.js')
