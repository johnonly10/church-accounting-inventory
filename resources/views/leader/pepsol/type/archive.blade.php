@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Types" active="Archived" home="Types" :home-route="route('leader.pepsol-types.index')" />

        <x-white-card title="Types" home-label="Back to" :home-route="route('leader.pepsol-types.index')" :showFilters="true" :filterProps="[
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
                                <x-staff.row-actions :restore="route('leader.pepsol-types.restore', $type->id)" :delete="route('leader.pepsol-types.forceDelete', $type->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="staff-empty">Nothing is archived.</td>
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
