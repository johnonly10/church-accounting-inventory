@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Signatures" />

        <x-white-card title="Signature" :create-route="route('staff.signatures.create')" :archive-route="route('staff.signatures.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or label',
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Label</th>
                            <th>Position</th>
                            <th>Printed on reports</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($signatures as $signature)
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
                        @empty
                            <tr>
                                <td colspan="5" class="staff-empty">No signatures found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $signatures->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Signature" />
    </div>
@endsection
