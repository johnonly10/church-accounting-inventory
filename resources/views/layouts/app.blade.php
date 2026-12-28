{{--
    The HTML document around every page. Role layouts extend this one, and pages extend a role layout:

    app
    ├── guest   public and sign-in pages
    │   └── member
    └── office  menu bar, side menu and footer of the back office
        ├── staff
        ├── leader
        ├── pastor
        └── ushering, music, dance, media, maintenance, posterity
--}}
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
