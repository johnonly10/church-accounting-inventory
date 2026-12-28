@extends('layouts.media')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Assignments" />

        <x-white-card title="Assignment" :create-route="route('media.assignments.create')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Event, person or duty',
        ]">
            <x-ui.table :rows="$assignments" empty="No assignments found." :headings="['Event', 'Date', 'Person', 'Duty', 'Actions' => 'staff-actions']">
                @foreach ($assignments as $assignment)
                    <tr data-label="{{ $assignment->user->name }}, {{ $assignment->duty }}">
                        <td>{{ $assignment->occasion()->name }}</td>
                        <td class="text-nowrap">{{ $assignment->startsAt()->format('M j, Y, g:i A') }}</td>
                        <td>{{ $assignment->user->name }}</td>
                        <td>{{ $assignment->duty }}</td>
                        <x-staff.row-actions :edit="route('media.assignments.edit', $assignment)" :delete="route('media.assignments.destroy', $assignment)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Assignment" />
    </div>
@endsection
