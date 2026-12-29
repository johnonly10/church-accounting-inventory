@extends('layouts.it')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="IT Dashboard" active="Overview" />

        <div class="staff-dash-bar flex-wrap">
            <span class="staff-muted">{{ now()->format('l, F j, Y') }}</span>
            <div class="flex-wrap">
                <a href="{{ route('it.system.index') }}" class="staff-btn staff-btn--plain"><i class="fas fa-server"></i> System</a>
                <a href="{{ route('it.tickets.index') }}" class="staff-btn staff-btn--primary"><i class="fas fa-headset"></i> Support Tickets</a>
            </div>
        </div>

        <div class="staff-stats it-stats">
            @foreach ($stats as [$label, $value, $url])
                <a href="{{ $url }}" class="staff-stat ticket-card">
                    <span>{{ $label }}</span>
                    <strong>{{ number_format($value) }}</strong>
                </a>
            @endforeach
        </div>

        <h2 class="staff-section-title">System health</h2>
        @include('it.partials.health')

        <h2 class="staff-section-title">Recent activities</h2>
        <x-white-card title="Activity" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name, reference or internet address',
            'dateFromLabel' => 'From',
            'dateToLabel' => 'To',
            'periods' => ['today' => 'Today', 'last-7' => 'Last 7 days', 'last-30' => 'Last 30 days'],
        ]">
            @include('it.partials.activity-table')
        </x-white-card>

        <section class="white_card staff-card mb_30">
            <x-white-card-header title="Latest errors" subTitle="From the log of the website" />
            <div class="white_card_body">
                @include('it.partials.errors', ['problems' => $errorLog])
                <a href="{{ route('it.system.index') }}" class="staff-btn staff-btn--link mt-2">See all</a>
            </div>
        </section>

        <x-sweet-alert entity="Dashboard" />
    </div>
@endsection

@include('includes.it.assets')
