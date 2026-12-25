@extends('layouts.' . $area)

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Event Details" />

        <x-white-card title="Event Details" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or location',
        ]">
            <x-ui.table :rows="$events" empty="No events found. Add an event first."
                :headings="['Name', 'Starts', 'Location', 'Details', 'Actions' => 'staff-actions']">
                @foreach ($events as $event)
                    @php $filled = $event->filledDetails(); @endphp
                    <tr data-label="{{ $event->name }}">
                        <td class="name">{{ $event->name }}</td>
                        <td class="text-nowrap">{{ $event->start_at->format('M j, Y, g:i A') }}</td>
                        <td>{{ $event->location }}</td>
                        <td class="text-nowrap">{{ $filled ? $filled . ' of ' . count($event::DETAILS) . ' filled in' : 'None yet' }}</td>
                        <td class="staff-actions">
                            <a href="{{ route($area . '.event-details.edit', $event->id) }}" class="staff-btn staff-btn--plain"
                                aria-label="{{ $filled ? 'Edit' : 'Add' }} details of {{ $event->name }}">{{ $filled ? 'Edit details' : 'Add details' }}</a>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Event" />
    </div>
@endsection
