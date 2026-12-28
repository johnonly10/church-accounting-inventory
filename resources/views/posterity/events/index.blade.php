@extends('layouts.posterity')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Events" />

        <x-white-card title="Event" :create-route="route('posterity.events.create')" :showFilters="true" :filterProps="['searchPlaceholder' => 'Name or place']">
            <x-ui.table :rows="$events" empty="No events found."
                :headings="['Name', 'Date and time', 'Ages', 'Children' => 'staff-amount', 'Registration', 'Actions' => 'staff-actions']">
                @foreach ($events as $event)
                    <tr data-label="{{ $event->name }}">
                        <td class="name"><a href="{{ route('posterity.events.show', $event) }}">{{ $event->name }}</a></td>
                        <td>{{ $event->schedule() }}</td>
                        <td>{{ $event->ageLabel() }}</td>
                        <td class="staff-amount">{{ $event->registrations_count }}{{ $event->capacity ? ' of ' . $event->capacity : '' }}</td>
                        <td><span @class(['staff-tag', 'staff-tag--good' => !$event->closedReason()])>{{ $event->closedReason() ? 'Closed' : 'Open' }}</span></td>
                        <x-staff.row-actions :edit="route('posterity.events.edit', $event)" :delete="$event->registrations_count ? null : route('posterity.events.destroy', $event)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Event" />
    </div>
@endsection
