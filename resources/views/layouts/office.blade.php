{{-- The back office shell. Do not extend it from a page: use layouts.staff, layouts.leader, layouts.pastor or layouts.ushering. --}}
@extends('layouts.app')

@section('head')
    @include('includes.office.head')
@endsection

@section('body-class', 'crm_body_bg staff-shell')

@section('body')
    @php
        $logo = \App\Models\Leader\Image::where('type', 'logo')->where('is_active', true)->first();
    @endphp

    <nav class="sidebar">
        <div class="logo d-flex justify-content-between align-items-center">
            <a class="large_logo" href="{{ route(auth()->user()->homeRoute()) }}">
                <img src="{{ asset($logo?->path ?: 'Images/logo.png') }}" alt="Logo">
            </a>

            <div class="sidebar_close_icon d-lg-none">
                <i class="ti-close"></i>
            </div>
        </div>

        <ul id="sidebar_menu">
            @yield('navigation')
        </ul>
    </nav>

    <section class="main_content dashboard_part large_header_bg">
        @include('includes.office.menu')

        <div class="main_content_iner overly_inner">
            <div class="container-fluid p-0">
                @yield('content')
            </div>
        </div>

        @include('includes.office.footer')
    </section>

    <div id="back-top" style="display: none;">
        <a title="Go to Top" href="#">
            <i class="ti-angle-up"></i>
        </a>
    </div>

    @include('includes.office.scripts')
@endsection
