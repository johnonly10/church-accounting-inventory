@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Ministries" />

        <x-white-card title="Ministry" :create-route="route('staff.ministries.create')" :archive-route="route('staff.ministries.archived')" :showFilters="true" :filterProps="[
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
                                <x-staff.row-actions :edit="route('staff.ministries.edit', $ministry->id)"
                                    :archive="route('staff.ministries.archive', $ministry->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="staff-empty">No ministries found.</td>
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
