@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Departments" />

        <x-white-card title="Department" :create-route="route('staff.departments.create')" :archive-route="route('staff.departments.archived')" :showFilters="true" :filterProps="[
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
                                <x-staff.row-actions :edit="route('staff.departments.edit', $department->id)"
                                    :archive="route('staff.departments.archive', $department->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="staff-empty">No departments found.</td>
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
