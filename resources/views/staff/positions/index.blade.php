@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Positions" />

        <x-white-card title="Position" :create-route="route('leader.positions.create')" :archive-route="route('leader.positions.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',
        ]">
            <x-ui.table :rows="$positions" empty="No positions found."
                :headings="['Name', 'Actions' => 'staff-actions']">
                @foreach ($positions as $position)
                    <tr data-label="{{ $position->name }}">
                        <td class="name">{{ $position->name }}</td>
                        <x-staff.row-actions :edit="route('leader.positions.edit', $position->id)"
                            :archive="route('leader.positions.archive', $position->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Position" />
    </div>
@endsection
