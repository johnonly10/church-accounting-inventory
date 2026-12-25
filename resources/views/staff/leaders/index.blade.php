@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Leaders" />

        <x-white-card title="Leader" :create-route="route('staff.leaders.create')" :archive-route="route('staff.leaders.archived')" :showFilters="true" :filterProps="[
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
                                <x-staff.row-actions :edit="route('staff.leaders.edit', $leader->id)"
                                    :archive="route('staff.leaders.archive', $leader->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="staff-empty">No leaders found.</td>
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
