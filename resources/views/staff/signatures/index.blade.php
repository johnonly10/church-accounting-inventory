@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Signatures" />

        <x-white-card title="Signature" :create-route="route('staff.signatures.create')" :archive-route="route('staff.signatures.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or label',
        ]">
            <x-ui.table :rows="$signatures" empty="No signatures found."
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
                        <x-staff.row-actions :edit="route('staff.signatures.edit', $signature->id)"
                            :archive="route('staff.signatures.archive', $signature->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Signature" />
    </div>
@endsection
