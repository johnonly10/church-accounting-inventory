@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Leaders" active="Archived" home="Leaders" :home-route="route('leader.leaders.index')" />

        <x-white-card title="Leaders" home-label="Back to" :home-route="route('leader.leaders.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name, nickname or cell name',
        ]">
            <x-ui.table :rows="$leaders" empty="Nothing is archived."
                :headings="['Name', 'Nickname', 'Cell Name', 'Actions' => 'staff-actions']">
                @foreach ($leaders as $leader)
                    <tr data-label="{{ $leader->name }}">
                        <td class="name">{{ $leader->name }}</td>
                        <td>{{ $leader->nickname }}</td>
                        <td>{{ $leader->cell_name }}</td>
                        <x-staff.row-actions :restore="route('leader.leaders.restore', $leader->id)"
                            :delete="route('leader.leaders.forceDelete', $leader->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Leader" />
    </div>
@endsection
