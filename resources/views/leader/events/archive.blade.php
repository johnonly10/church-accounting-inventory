@extends('layouts.' . $area)

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Archived Events" active="Archived" home="Events" :home-route="route($area . '.events.index')" />

        <x-white-card title="Events" home-label="Back to" :home-route="route($area . '.events.index')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or location',
        ]">
            <x-ui.table :rows="$events" empty="Nothing is archived."
                :headings="['Name', 'Starts', 'Ends', 'Location', 'Joined', 'Actions' => 'staff-actions']">
                @foreach ($events as $event)
                    <tr data-label="{{ $event->name }}">
                        <td class="name">{{ $event->name }}</td>
                        <td class="text-nowrap">{{ $event->start_at->format('M j, Y, g:i A') }}</td>
                        <td class="text-nowrap">{{ $event->ends_at->format('M j, Y, g:i A') }}</td>
                        <td>{{ $event->location }}</td>
                        <td>{{ $event->members_count }}</td>
                        <x-staff.row-actions :restore="route($area . '.events.restore', $event->id)" :delete="route($area . '.events.forceDelete', $event->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Event" />
    </div>
@endsection
