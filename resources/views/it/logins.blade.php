@extends('layouts.it')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Login Activities" />

        <x-white-card title="Login" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name, email or internet address',
            'dateFromLabel' => 'From',
            'dateToLabel' => 'To',
            'periods' => ['today' => 'Today', 'last-7' => 'Last 7 days', 'last-30' => 'Last 30 days'],
            'filter1Label' => 'Event',
            'filter1Name' => 'action',
            'filter1Options' => \App\Http\Services\IT\LoginActivityService::actionOptions(),
            'filter2Label' => 'Order',
            'filter2Empty' => 'Newest',
            'filter2Name' => 'order',
            'filter2Options' => \App\Http\Services\IT\LoginActivityService::ORDERS,
        ]">
            @include('it.partials.activity-table')
        </x-white-card>

        <x-sweet-alert entity="Login" />
    </div>
@endsection

@include('includes.it.assets')
