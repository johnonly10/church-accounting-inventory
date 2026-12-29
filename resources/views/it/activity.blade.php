@extends('layouts.it')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Activity Logs" />

        <x-white-card title="Activity" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name, reference or internet address',
            'dateFromLabel' => 'From',
            'dateToLabel' => 'To',
            'periods' => ['today' => 'Today', 'last-7' => 'Last 7 days', 'last-30' => 'Last 30 days'],
            'filter1Label' => 'Activity',
            'filter1Name' => 'action',
            'filter1Options' => \App\Models\Security\AuditLog::ACTIONS,
        ]">
            @include('it.partials.activity-table')
        </x-white-card>

        <x-sweet-alert entity="Activity" />
    </div>
@endsection

@include('includes.it.assets')
