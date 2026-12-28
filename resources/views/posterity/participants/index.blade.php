@extends('layouts.posterity')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Children" />

        <x-white-card title="Child" :showFilters="true" :filterProps="['searchPlaceholder' => 'Child or parent']">
            <x-ui.table :rows="$participants" empty="No children found." :headings="['Name', 'Age' => 'staff-amount', 'Parent or guardian', 'Emergency number', 'Events' => 'staff-amount']">
                @foreach ($participants as $participant)
                    <tr>
                        <td class="name"><a href="{{ route('posterity.participants.show', $participant) }}">{{ $participant->name }}</a></td>
                        <td class="staff-amount">{{ $participant->age() }}</td>
                        <td>{{ $participant->guardian->name }}</td>
                        <td>{{ $participant->emergency_number }}</td>
                        <td class="staff-amount">{{ $participant->registrations_count }}</td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Child" />
    </div>
@endsection
