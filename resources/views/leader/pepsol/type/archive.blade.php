@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Types" active="Archived" home="Types" :home-route="route('leader.pepsol-types.index')" />

        <x-white-card title="Types" home-label="Back to" :home-route="route('leader.pepsol-types.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or code',
        ]">
            <x-ui.table :rows="$types" empty="Nothing is archived."
                :headings="['Name', 'Code', 'Actions' => 'staff-actions']">
                @foreach ($types as $type)
                    <tr data-label="{{ $type->name }}">
                        <td class="name">{{ $type->name }}</td>
                        <td>{{ $type->code }}</td>
                        <x-staff.row-actions :restore="route('leader.pepsol-types.restore', $type->id)" :delete="route('leader.pepsol-types.forceDelete', $type->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Type" />
    </div>
@endsection
