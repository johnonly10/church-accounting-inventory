@extends('layouts.posterity')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="$event->name" active="Event" home="Events" :home-route="route('posterity.events.index')" />

        <div class="white_card staff-card mb_30">
            <div class="white_card_body">
                <div class="staff-report-bar mb-0">
                    <p>
                        <strong>{{ $event->schedule() }}</strong><br>{{ $event->location }}. {{ $event->ageLabel() }}.<br>
                        {{ $event->closedReason() ?? 'Registration is open.' }}
                    </p>
                    <div>
                        <a href="{{ route('posterity.attendance.show', $event) }}" class="staff-btn staff-btn--primary"><i class="fas fa-clipboard-check"></i> {{ $event->takesAttendance() ? 'Check attendance' : 'Attendance sheet' }}</a>
                        <a href="{{ route('posterity.events.edit', $event) }}" class="staff-btn staff-btn--plain"><i class="fas fa-pen"></i> Edit</a>
                    </div>
                </div>
                @if ($event->description)
                    <p class="staff-message mt-3">{{ $event->description }}</p>
                @endif
            </div>
        </div>

        <div class="staff-stats">
            @foreach ([
                'Registered' => $registrations->count() . ($event->capacity ? ' of ' . $event->capacity : ''),
                'With consent' => $registrations->whereNotNull('consent')->count(),
                'Present' => $registrations->where('attendance.status', 'present')->count(),
                'Absent' => $registrations->where('attendance.status', 'absent')->count(),
            ] as $label => $value)
                <div class="staff-stat">
                    <span>{{ $label }}</span>
                    <strong>{{ $value }}</strong>
                </div>
            @endforeach
        </div>

        <div class="white_card staff-card mb_30">
            <x-white-card-header title="Registered children" subTitle="" />
            <div class="white_card_body">
                @if ($registrations->isEmpty())
                    <p class="mb-0">No children are registered yet.</p>
                @else
                    <div class="ministry-table ministry-table--cards">
                        <table class="table">
                            <thead>
                                <tr><th>Child</th><th>Age</th><th>Emergency contact</th><th>Consent</th><th>Attendance</th><th>Email to parent</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($registrations as $registration)
                                    @php
                                        $child = $registration->participant;
                                        $attendance = $registration->attendance;
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ route('posterity.participants.show', $child) }}">{{ $child->name }}</a>
                                            @if ($child->medical_notes)
                                                <br><span class="staff-tag staff-tag--primary">Medical notes</span>
                                            @endif
                                        </td>
                                        <td data-title="Age">{{ $child->age() }}</td>
                                        <td data-title="Emergency contact">{{ $child->emergency_contact }}<br><a href="tel:{{ preg_replace('/[^0-9+]/', '', $child->emergency_number) }}">{{ $child->emergency_number }}</a></td>
                                        <td data-title="Consent">
                                            @if ($registration->consent)
                                                <a href="{{ route('posterity.consents.show', $registration->consent) }}">Signed</a>
                                            @else
                                                <span class="staff-tag">Not yet</span>
                                            @endif
                                        </td>
                                        <td data-title="Attendance">{{ $attendance?->statusLabel() ?? 'Not checked yet' }}
                                            @if ($attendance)
                                                <br><small class="staff-hint">{{ $attendance->checkedBy() }}</small>
                                            @endif
                                        </td>
                                        <td data-title="Email to parent">{{ $attendance?->notifications->sortBy('id')->last()?->stateLabel() ?? 'None' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <x-sweet-alert entity="Event" />
    </div>
@endsection

@include('includes.ministry.assets')
