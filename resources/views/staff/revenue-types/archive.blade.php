@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Revenue Types" active="Archived" home="Revenue Types" :home-route="route('staff.revenue-types.index')" />

        <x-white-card title="Revenue Types" home-label="Back to" :home-route="route('staff.revenue-types.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($revenue_types as $revenueType)
                            <tr data-label="{{ $revenueType->name }}">
                                <td class="name">{{ $revenueType->name }}</td>
                                <x-staff.row-actions :restore="route('staff.revenue-types.restore', $revenueType->id)"
                                    :delete="route('staff.revenue-type.forceDelete', $revenueType->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="staff-empty">Nothing is archived.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $revenue_types->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Revenue Type" />
    </div>
@endsection
