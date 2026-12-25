@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Pepsol Types" />

        <x-white-card title="Type" :create-route="route('leader.pepsol-types.create')" :archive-route="route('leader.pepsol-types.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or code',
        ]">
            <x-ui.table :rows="$types" empty="No types found."
                :headings="['Name', 'Code', 'Actions' => 'staff-actions']">
                @foreach ($types as $type)
                    <tr data-label="{{ $type->name }}">
                        <td class="name">{{ $type->name }}</td>
                        <td>{{ $type->code }}</td>
                        <x-staff.row-actions :edit="route('leader.pepsol-types.edit', $type->id)" :archive="route('leader.pepsol-types.archive', $type->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Type" />
    </div>
@endsection
