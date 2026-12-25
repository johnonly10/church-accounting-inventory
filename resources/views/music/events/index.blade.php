@extends('layouts.music')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Events and Lineups" />

        <x-white-card title="Music Event" :create-route="route('music.events.create')" create-label="Post" :showFilters="true" :filterProps="['searchPlaceholder' => 'Name or place']">
            <x-ui.table :rows="$events" empty="No music events found."
                :headings="['Name', 'Date and time', 'Songs' => 'staff-amount', 'People' => 'staff-amount', 'Actions' => 'staff-actions']">
                @foreach ($events as $event)
                    <tr data-label="{{ $event->name }}">
                        <td class="name"><a href="{{ route('music.events.show', $event) }}">{{ $event->name }}</a></td>
                        <td>{{ $event->schedule() }}</td>
                        <td class="staff-amount">{{ $event->lineup_count }}</td>
                        <td class="staff-amount">{{ $event->assignments_count }}</td>
                        <x-staff.row-actions :edit="route('music.events.edit', $event)" :delete="route('music.events.destroy', $event)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Music Event" />
    </div>
@endsection
