{{-- Members use the public site with their own profile pages. --}}
@extends('layouts.guest')

{{-- Before the page's own styles, such as the page header --}}
@prepend('styles')
    @vite(['resources/css/pages/pepsol.css', 'resources/css/pages/member-profile.css'])
@endprepend
