{{-- Do not extend this from a page. Use the layout of the role --}}
@extends('layouts.app')

@section('head')
    @include('includes.office.head')
@endsection

@section('body-class', 'crm_body_bg staff-shell')

@section('body')
    @php
        $logo = \App\Models\Leader\Image::where('type', 'logo')->where('is_active', true)->first();
    @endphp

    <nav class="sidebar" id="office-menu" aria-label="Menu">
        <div class="logo d-flex justify-content-between align-items-center">
            <a class="large_logo" href="{{ route(auth()->user()->homeRoute()) }}">
                <img src="{{ asset($logo?->path ?: 'Images/logo.png') }}" alt="Logo">
            </a>

            <button type="button" class="staff-menu-close" aria-label="Close the menu">
                <i class="fas fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <ul id="sidebar_menu">
            @yield('navigation')

            @can('announcements.send')
                <x-navigation.sidebar-item title="Announcements" icon="fas fa-bullhorn" :route="route('announcements.create')" :current="request()->routeIs('announcements.*')" />
            @endcan
            @can('tickets.create')
                <x-navigation.sidebar-item title="IT Support" icon="fas fa-headset" :route="route('support.tickets.index')" :current="request()->routeIs('support.*')" />
            @endcan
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
