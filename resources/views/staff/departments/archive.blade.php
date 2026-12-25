@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Departments" active="Archived" home="Departments" :home-route="route('staff.departments.index')" />

        <x-white-card title="Departments" home-label="Back to" :home-route="route('staff.departments.index')" :showFilters="true" :filterProps="[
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
                        @forelse ($departments as $department)
                            <tr data-label="{{ $department->name }}">
                                <td class="name">{{ $department->name }}</td>
                                <x-staff.row-actions :restore="route('staff.departments.restore', $department->id)"
                                    :delete="route('staff.departments.forceDelete', $department->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="staff-empty">Nothing is archived.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $departments->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Department" />
    </div>
@endsection
