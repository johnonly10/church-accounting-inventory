<!DOCTYPE html>
<html lang="en">

<head>
    @include('includes.staff-head')
    {{-- After the theme and Bootstrap, so it can style them --}}
    <link rel="stylesheet" href="{{ asset('css/staff/staff.css') }}?v={{ @filemtime(public_path('css/staff/staff.css')) }}">
    @stack('styles')
</head>

<body class="crm_body_bg staff-shell">

    @include('includes.staff-sidebar')

    <section class="main_content dashboard_part large_header_bg">

        @include('includes.staff-menu')

        <div class="main_content_iner overly_inner">
            <div class="container-fluid p-0">
                @yield('content')
            </div>
        </div>

        @include('includes.staff-footer')

    </section>

    <div id="back-top" style="display: none;">
        <a title="Go to Top" href="#">
            <i class="ti-angle-up"></i>
        </a>
    </div>

    @include('includes.staff-scripts')
    <script src="{{ asset('js/staff/staff.js') }}?v={{ @filemtime(public_path('js/staff/staff.js')) }}"></script>

    @vite(['resources/js/app.js'])
    @stack('scripts')
</body>

</html>
