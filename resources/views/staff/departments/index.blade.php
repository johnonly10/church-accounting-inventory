@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Departments" />

        <x-white-card title="Department" :create-route="route('staff.departments.create')" :archive-route="route('staff.departments.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',
        ]">
            <x-ui.table :rows="$departments" empty="No departments found."
                :headings="['Name', 'Actions' => 'staff-actions']">
                @foreach ($departments as $department)
                    <tr data-label="{{ $department->name }}">
                        <td class="name">{{ $department->name }}</td>
                        <x-staff.row-actions :edit="route('staff.departments.edit', $department->id)"
                            :archive="route('staff.departments.archive', $department->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Department" />
    </div>
@endsection
