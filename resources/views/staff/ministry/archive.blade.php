@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Ministries" active="Archived" home="Ministries" :home-route="route('leader.ministries.index')" />

        <x-white-card title="Ministries" home-label="Back to" :home-route="route('leader.ministries.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',
        ]">
            <x-ui.table :rows="$ministries" empty="Nothing is archived."
                :headings="['Name', 'Actions' => 'staff-actions']">
                @foreach ($ministries as $ministry)
                    <tr data-label="{{ $ministry->name }}">
                        <td class="name">{{ $ministry->name }}</td>
                        <x-staff.row-actions :restore="route('leader.ministries.restore', $ministry->id)"
                            :delete="route('leader.ministries.forceDelete', $ministry->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Ministry" />
    </div>
@endsection
