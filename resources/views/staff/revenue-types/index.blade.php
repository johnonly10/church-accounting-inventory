@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Revenue Types" />

        <x-white-card title="Revenue Type" :create-route="route('staff.revenue-types.create')" :archive-route="route('staff.revenue-types.archived')" :showFilters="true" :filterProps="[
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
                                <x-staff.row-actions :edit="route('staff.revenue-types.edit', $revenueType->id)"
                                    :archive="route('staff.revenue-types.archive', $revenueType->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="staff-empty">No revenue types found.</td>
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
