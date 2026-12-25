{{-- Title, description, canonical, JSON-LD and WebMCP tools for the public pages --}}
@php
    use App\Support\SiteSeo;

    $seoModule = $pepsolName ?? null;
    $seoLesson = $lesson ?? null;
    // From the address: a page that lists events also has an $event
    $seoEvent = Route::is('events.show') ? request()->route('event') : null;
    $seoPage = SiteSeo::page(Route::currentRouteName(), $seoModule, $seoLesson, $seoEvent);
    $seoPageNumber = (int) request()->query('page', 1);
    $seoUrl = url()->current() . ($seoPageNumber > 1 ? '?page=' . $seoPageNumber : '');
    $seoModules = $pepsolNames ?? (Route::is('pepsol.index') ? $names ?? [] : []);
    $seoTools = [
        'endpoint' => route('mcp', absolute: false),
        'tools' => App\Http\Services\Agent\McpService::tools(),
    ];
@endphp
<title>{{ $seoPage['title'] }}</title>
<meta name="description" content="{{ $seoPage['description'] }}">
@if (Route::is('search'))
    <meta name="robots" content="noindex, follow">
@endif
<link rel="canonical" href="{{ $seoUrl }}">
<link rel="alternate" type="text/markdown" href="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('church.name') }}">
<meta property="og:title" content="{{ $seoPage['title'] }}">
<meta property="og:description" content="{{ $seoPage['description'] }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:image" content="{{ $seoEvent ? asset($seoEvent->image_path) : asset('Images/Home/hero-church.webp') }}">
<script type="application/ld+json">{!! SiteSeo::encode(SiteSeo::jsonLd($seoPage, $seoUrl, $seoModules, $seoModule, $seoLesson)) !!}</script>
<script type="application/json" id="webmcp-tools">{!! SiteSeo::encode($seoTools) !!}</script>
<script src="{{ asset('js/webmcp.js') }}?v={{ @filemtime(public_path('js/webmcp.js')) }}" defer></script>
