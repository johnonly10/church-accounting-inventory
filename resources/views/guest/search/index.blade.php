@extends('layouts.guest')

@push('styles')
    @vite('resources/css/pages/search.css')
@endpush

@section('content')
    <x-hero-section :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Search']]"
        title="Search" subtitle="Find lessons, modules, events and church information." />

    <div class="sr sr-page">
        <form action="{{ route('search') }}" method="GET" role="search" class="sr-form" data-search-form>
            <i class="fas fa-search" aria-hidden="true"></i>
            <input type="search" name="q" value="{{ $query }}" class="sr-input" maxlength="100" autocomplete="off"
                placeholder="Search the site..." aria-label="Search the site">
            <button type="submit" class="sr-submit">Search</button>
        </form>

        @include('guest.search.results')
    </div>
@endsection
