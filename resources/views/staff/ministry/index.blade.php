@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Ministries" />

        <x-white-card title="Ministry" :create-route="route('leader.ministries.create')" :archive-route="route('leader.ministries.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',
        ]">
            <x-ui.table :rows="$ministries" empty="No ministries found."
                :headings="['Name', 'Actions' => 'staff-actions']">
                @foreach ($ministries as $ministry)
                    <tr data-label="{{ $ministry->name }}">
                        <td class="name">{{ $ministry->name }}</td>
                        <x-staff.row-actions :edit="route('leader.ministries.edit', $ministry->id)"
                            :archive="route('leader.ministries.archive', $ministry->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Ministry" />
    </div>
@endsection
