<title>@stack('page-title')Emmanuel World Mission Church</title>

<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('vendors/themefy_icon/themify-icons.css') }}">
<link rel="stylesheet" href="{{ asset('vendors/niceselect/css/nice-select.css') }}">
<link rel="stylesheet" href="{{ asset('vendors/datepicker/date-picker.css') }}">
<link rel="stylesheet" href="{{ asset('vendors/scroll/scrollable.css') }}">
<link rel="stylesheet" href="{{ asset('css/metisMenu.css') }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/colors/default.css') }}" id="colorSkinCSS">

@vite(['resources/css/app.css'])

{{-- After the theme and Bootstrap, so it can style them --}}
<link rel="stylesheet" href="{{ asset('css/staff/staff.css') }}?v={{ @filemtime(public_path('css/staff/staff.css')) }}">
<link rel="stylesheet" href="{{ asset('css/staff/mobile.css') }}?v={{ @filemtime(public_path('css/staff/mobile.css')) }}">
