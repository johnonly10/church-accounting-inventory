@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Pepsol Types" />

        <x-white-card title="Type" :create-route="route('leader.pepsol-types.create')" :archive-route="route('leader.pepsol-types.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or code',
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Code</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($types as $type)
                            <tr data-label="{{ $type->name }}">
                                <td class="name">{{ $type->name }}</td>
                                <td>{{ $type->code }}</td>
                                <x-staff.row-actions :edit="route('leader.pepsol-types.edit', $type->id)" :archive="route('leader.pepsol-types.archive', $type->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="staff-empty">No types found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $types->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Type" />
    </div>
@endsection
