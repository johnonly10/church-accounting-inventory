@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Ministries" active="Archived" home="Ministries" :home-route="route('staff.ministries.index')" />

        <x-white-card title="Ministries" home-label="Back to" :home-route="route('staff.ministries.index')" :showFilters="true" :filterProps="[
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
                        @forelse ($ministries as $ministry)
                            <tr data-label="{{ $ministry->name }}">
                                <td class="name">{{ $ministry->name }}</td>
                                <x-staff.row-actions :restore="route('staff.ministries.restore', $ministry->id)"
                                    :delete="route('staff.ministries.forceDelete', $ministry->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="staff-empty">Nothing is archived.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $ministries->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Ministry" />
    </div>
@endsection
