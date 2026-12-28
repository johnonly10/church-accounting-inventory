@extends('layouts.' . $area)

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Events" />

        <x-white-card title="Event" :create-route="route($area . '.events.create')" :archive-route="route($area . '.events.archived')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or location',
        ]">
            <x-ui.table :rows="$events" empty="No events found."
                :headings="['Name', 'Starts', 'Ends', 'Location', 'Joined', 'Actions' => 'staff-actions']">
                @foreach ($events as $event)
                    <tr data-label="{{ $event->name }}">
                        <td class="name">{{ $event->name }}</td>
                        <td class="text-nowrap">{{ $event->start_at->format('M j, Y, g:i A') }}</td>
                        <td class="text-nowrap">{{ $event->ends_at->format('M j, Y, g:i A') }}</td>
                        <td>{{ $event->location }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route($area . '.events.show', $event->id) }}"
                                aria-label="See who joined {{ $event->name }}">{{ $event->members_count }}{{ $event->capacity ? ' of ' . $event->capacity : '' }}</a>
                        </td>
                        <x-staff.row-actions :edit="route($area . '.events.edit', $event->id)" :archive="route($area . '.events.archive', $event->id)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Event" />
    </div>
@endsection
