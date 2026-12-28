@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Departments" active="Archived" home="Departments" :home-route="route('leader.departments.index')" />

        <x-white-card title="Departments" home-label="Back to" :home-route="route('leader.departments.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',
        ]">
            <x-ui.table :rows="$departments" empty="Nothing is archived."
                :headings="['Name', 'Actions' => 'staff-actions']">
                @foreach ($departments as $department)
                    <tr data-label="{{ $department->name }}">
                        <td class="name">{{ $department->name }}</td>
                        <x-staff.row-actions :restore="route('leader.departments.restore', $department->id)"
                            :delete="route('leader.departments.forceDelete', $department->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Department" />
    </div>
@endsection
