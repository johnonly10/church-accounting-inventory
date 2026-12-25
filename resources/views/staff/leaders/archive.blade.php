@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Leaders" active="Archived" home="Leaders" :home-route="route('staff.leaders.index')" />

        <x-white-card title="Leaders" home-label="Back to" :home-route="route('staff.leaders.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name, nickname or cell name',
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Nickname</th>
                            <th>Cell Name</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($leaders as $leader)
                            <tr data-label="{{ $leader->name }}">
                                <td class="name">{{ $leader->name }}</td>
                                <td>{{ $leader->nickname }}</td>
                                <td>{{ $leader->cell_name }}</td>
                                <x-staff.row-actions :restore="route('staff.leaders.restore', $leader->id)"
                                    :delete="route('staff.leaders.forceDelete', $leader->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="staff-empty">Nothing is archived.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $leaders->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Leader" />
    </div>
@endsection
