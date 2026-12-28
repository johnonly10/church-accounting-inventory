{{-- Base layout. guest, member and office layouts extend this --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="{{ asset('Images/logo.png') }}">
    @yield('head')
    @stack('styles')
</head>

<body class="@yield('body-class')">
    @include('includes.shared.notice')
    @yield('body')
    @stack('scripts')
</body>

</html>
