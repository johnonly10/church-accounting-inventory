@extends('layouts.posterity')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Registrations" />

        <x-white-card title="Registration" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Child or event',
            'filter1Label' => 'Status',
            'filter1Name' => 'status',
            'filter1Options' => \App\Models\Posterity\PosterityRegistration::getStatusOptions(),
        ]">
            <x-ui.table :rows="$registrations" empty="No registrations found." :headings="['Child', 'Parent or guardian', 'Event', 'Consent', 'Attendance', 'Status']">
                @foreach ($registrations as $registration)
                    <tr>
                        <td><a href="{{ route('posterity.participants.show', $registration->participant) }}">{{ $registration->participant->name }}</a></td>
                        <td>{{ $registration->participant->guardian->name }}</td>
                        <td><a href="{{ route('posterity.events.show', $registration->event) }}">{{ $registration->event->name }}</a></td>
                        <td>
                            @if ($registration->consent)
                                <a href="{{ route('posterity.consents.show', $registration->consent) }}">Signed</a>
                            @else
                                Not yet
                            @endif
                        </td>
                        <td>{{ $registration->attendance?->statusLabel() ?? 'Not marked' }}</td>
                        <td><span @class(['staff-tag', 'staff-tag--good' => $registration->status === 'registered'])>{{ $registration::getStatusOptions()[$registration->status] }}</span></td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Registration" />
    </div>
@endsection
