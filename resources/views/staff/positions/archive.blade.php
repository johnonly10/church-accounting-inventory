@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Positions" active="Archived" home="Positions" :home-route="route('leader.positions.index')" />

        <x-white-card title="Positions" home-label="Back to" :home-route="route('leader.positions.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',
        ]">
            <x-ui.table :rows="$positions" empty="Nothing is archived."
                :headings="['Name', 'Actions' => 'staff-actions']">
                @foreach ($positions as $position)
                    <tr data-label="{{ $position->name }}">
                        <td class="name">{{ $position->name }}</td>
                        <x-staff.row-actions :restore="route('leader.positions.restore', $position->id)"
                            :delete="route('leader.positions.forceDelete', $position->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Position" />
    </div>
@endsection
