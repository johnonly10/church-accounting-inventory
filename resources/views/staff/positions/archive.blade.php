@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Positions" active="Archived" home="Positions" :home-route="route('staff.positions.index')" />

        <x-white-card title="Positions" home-label="Back to" :home-route="route('staff.positions.index')" :showFilters="true" :filterProps="[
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
                                <x-staff.row-actions :restore="route('staff.positions.restore', $position->id)"
                                    :delete="route('staff.positions.forceDelete', $position->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="staff-empty">Nothing is archived.</td>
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
