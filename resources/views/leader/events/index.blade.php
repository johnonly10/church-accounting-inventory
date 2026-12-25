@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Events" />

        <x-white-card title="Event" :create-route="route('leader.events.create')" :archive-route="route('leader.events.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or location',
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Starts</th>
                            <th>Ends</th>
                            <th>Location</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($events as $event)
                            <tr data-label="{{ $event->name }}">
                                <td class="name">{{ $event->name }}</td>
                                <td class="text-nowrap">{{ $event->start_at->format('M j, Y, g:i A') }}</td>
                                <td class="text-nowrap">{{ $event->ends_at->format('M j, Y, g:i A') }}</td>
                                <td>{{ $event->location }}</td>
                                <x-staff.row-actions :edit="route('leader.events.edit', $event->id)" :archive="route('leader.events.archive', $event->id)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="staff-empty">No events found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $events->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="Event" />
    </div>
@endsection
