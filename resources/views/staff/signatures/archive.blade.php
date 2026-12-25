@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Signatures" active="Archived" home="Signatures" :home-route="route('staff.signatures.index')" />

        <x-white-card title="Signatures" home-label="Back to" :home-route="route('staff.signatures.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or label',
        ]">
            <x-ui.table :rows="$signatures" empty="Nothing is archived."
                :headings="['Name', 'Label', 'Position', 'Printed on reports', 'Actions' => 'staff-actions']">
                @foreach ($signatures as $signature)
                    <tr data-label="{{ $signature->name }}">
                        <td class="name">{{ $signature->name }}</td>
                        <td>{{ $signature->label }}</td>
                        <td>{{ $signature->position?->name }}</td>
                        <td>
                            @if ($signature->is_active)
                                <span class="staff-tag staff-tag--good">Yes</span>
                            @else
                                <span class="staff-tag">No</span>
                            @endif
                        </td>
                        <x-staff.row-actions :restore="route('staff.signatures.restore', $signature->id)"
                            :delete="route('staff.signatures.forceDelete', $signature->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Signature" />
    </div>
@endsection
