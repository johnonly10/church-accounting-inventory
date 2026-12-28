@extends('layouts.app')

@section('head')
    @include('includes.guest.head')
@endsection

@section('body')
    @include('includes.guest.navigation')
    @include('includes.guest.search')

    <main id="main-content">
        @yield('content')
    </main>

    @include('includes.guest.footer')
@endsection
