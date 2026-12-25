@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Main Topic Names" />

        <x-white-card title="Name" :create-route="route('leader.pepsol-names.create')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or code',
        ]">
            <x-ui.table :rows="$pepsolNames" empty="No names found."
                :headings="['Picture', 'Name', 'Code', 'Actions' => 'staff-actions']">
                @foreach ($pepsolNames as $pepsolName)
                    <tr data-label="{{ $pepsolName->name }}">
                        <td>
                            <img src="{{ asset('Images/Pepsol/Name/' . $pepsolName->image) }}" alt="" class="staff-thumb preview-image"
                                onerror="this.remove()">
                        </td>
                        <td class="name">{{ $pepsolName->name }}</td>
                        <td>{{ $pepsolName->code }}</td>
                        <x-staff.row-actions :edit="route('leader.pepsol-names.edit', $pepsolName->id)" :delete="route('leader.pepsol-names.destroy', $pepsolName->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Name" />
    </div>
@endsection

@push('styles')
    <style>
        .preview-image {
            transition: transform 0.2s;
        }

        .preview-image:hover {
            transform: scale(3);
            position: relative;
            z-index: 1000;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
@endpush
