@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Positions" />

        <x-white-card title="Position" :create-route="route('staff.positions.create')" :archive-route="route('staff.positions.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name',
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($positions as $position)
                            <tr data-label="{{ $position->name }}">
                                <td class="name">{{ $position->name }}</td>
                                <x-staff.row-actions :edit="route('staff.positions.edit', $position->id)"
                                    :archive="route('staff.positions.archive', $position->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="staff-empty">No positions found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $positions->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Position" />
    </div>
@endsection
