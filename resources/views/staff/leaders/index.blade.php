@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Leaders" />

        <x-white-card title="Leader" :create-route="route('leader.leaders.create')" :archive-route="route('leader.leaders.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name, nickname or cell name',
        ]">
            <x-ui.table :rows="$leaders" empty="No leaders found."
                :headings="['Name', 'Nickname', 'Cell Name', 'Actions' => 'staff-actions']">
                @foreach ($leaders as $leader)
                    <tr data-label="{{ $leader->name }}">
                        <td class="name">{{ $leader->name }}</td>
                        <td>{{ $leader->nickname }}</td>
                        <td>{{ $leader->cell_name }}</td>
                        <x-staff.row-actions :edit="route('leader.leaders.edit', $leader->id)"
                            :archive="route('leader.leaders.archive', $leader->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Leader" />
    </div>
@endsection
