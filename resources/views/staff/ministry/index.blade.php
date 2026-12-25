@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Ministries" />

        <x-white-card title="Ministry" :create-route="route('staff.ministries.create')" :archive-route="route('staff.ministries.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',
        ]">
            <x-ui.table :rows="$ministries" empty="No ministries found."
                :headings="['Name', 'Actions' => 'staff-actions']">
                @foreach ($ministries as $ministry)
                    <tr data-label="{{ $ministry->name }}">
                        <td class="name">{{ $ministry->name }}</td>
                        <x-staff.row-actions :edit="route('staff.ministries.edit', $ministry->id)"
                            :archive="route('staff.ministries.archive', $ministry->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Ministry" />
    </div>
@endsection
