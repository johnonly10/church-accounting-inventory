@extends('layouts.posterity')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Attendance" />

        <x-white-card title="Attendance" :showFilters="true" :filterProps="['searchPlaceholder' => 'Event or place']">
            <x-ui.table :rows="$events" empty="No events yet. An event is here from the day it happens."
                :headings="['Event', 'Date and time', 'Registered' => 'staff-amount', 'In the event' => 'staff-amount', 'Not in the event' => 'staff-amount', 'Actions' => 'staff-actions']">
                @foreach ($events as $event)
                    <tr>
                        <td class="name">
                            <a href="{{ route('posterity.attendance.show', $event) }}">{{ $event->name }}</a>
                            @if ($event->starts_at->isToday())
                                <span class="staff-tag staff-tag--good">Today</span>
                            @endif
                        </td>
                        <td>{{ $event->schedule() }}</td>
                        <td class="staff-amount">{{ $event->registrations_count }}</td>
                        <td class="staff-amount">{{ $event->present_count }}</td>
                        <td class="staff-amount">{{ $event->absent_count }}</td>
                        <td class="staff-actions">
                            <a href="{{ route('posterity.attendance.show', $event) }}" class="staff-btn staff-btn--plain" aria-label="Open the attendance of {{ $event->name }}">Open</a>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Attendance" />
    </div>
@endsection
