@extends('layouts.dance')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Events and Dancers" />

        <x-white-card title="Event" :showFilters="true" :filterProps="['searchPlaceholder' => 'Name or place']">
            <x-ui.table :rows="$events" empty="No events found. The music ministry adds them."
                :headings="['Name', 'Date and time', 'Songs' => 'staff-amount', 'Dancers' => 'staff-amount', 'Actions' => 'staff-actions']">
                @foreach ($events as $event)
                    <tr>
                        <td class="name">{{ $event->name }}</td>
                        <td>{{ $event->schedule() }}</td>
                        <td class="staff-amount">{{ $event->lineup_count }}</td>
                        <td class="staff-amount">{{ $event->dance_assignments_count }}</td>
                        <td class="staff-actions">
                            <a href="{{ route('dance.assignments.show', $event) }}" class="staff-btn staff-btn--plain" aria-label="Dancers of {{ $event->name }}">Dancers</a>
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Assignment" />
    </div>
@endsection
