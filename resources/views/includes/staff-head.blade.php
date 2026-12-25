<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
@if ($withTitle ?? true)
    <title>@stack('page-title')Emmanuel World Mission Church</title>
@endif

<link rel="shortcut icon" href="{{ asset('Images/logo.png') }}">

<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('vendors/themefy_icon/themify-icons.css') }}">
<link rel="stylesheet" href="{{ asset('vendors/niceselect/css/nice-select.css') }}">
{{-- <link rel="stylesheet" href="{{ asset('vendors/font_awesome/css/all.min.css') }}"> --}}
<link rel="stylesheet" href="{{ asset('vendors/datepicker/date-picker.css') }}">
<link rel="stylesheet" href="{{ asset('vendors/scroll/scrollable.css') }}">
<link rel="stylesheet" href="{{ asset('css/metisMenu.css') }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="{{ asset('css/colors/default.css') }}" id="colorSkinCSS">
{{-- <link rel="stylesheet" href="{{ asset('vendors/package/dist/sweetalert2.min.css') }}"> --}}


@vite(['resources/css/app.css'])
