@extends('layouts.posterity')

@php
    $open = $event->takesAttendance();
    $started = $event->starts_at->isPast();
    $unmarked = $registrations->whereNull('attendance');
    $choices = ['present' => 'In the event', 'absent' => 'Not in the event'];
@endphp

@section('content')
    <div class="container-fluid p-0">
        <x-page-title :title="'Attendance: ' . $event->name" active="Sheet" home="Attendance" :home-route="route('posterity.attendance.index')" />

        <div class="white_card staff-card mb_30">
            <div class="white_card_body">
                <div class="staff-report-bar mb-0">
                    <p><strong>{{ $event->schedule() }}</strong><br>{{ $event->location }}</p>
                    <div>
                        <button type="button" class="staff-btn staff-btn--plain" onclick="window.print()"><i class="fas fa-print"></i> Print list</button>
                        <a href="{{ route('posterity.events.show', $event) }}" class="staff-btn staff-btn--plain">See event</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="staff-stats">
            @foreach ([
                'Registered' => $registrations->count(),
                'In the event' => $registrations->where('attendance.status', 'present')->count(),
                'Not in the event' => $registrations->where('attendance.status', 'absent')->count(),
                'Not checked yet' => $unmarked->count(),
            ] as $label => $value)
                <div class="staff-stat">
                    <span>{{ $label }}</span>
                    <strong>{{ $value }}</strong>
                </div>
            @endforeach
        </div>

        <div class="white_card staff-card mb_30" data-attendance>
            <x-white-card-header title="Registered children" :subTitle="match (true) {
                !$open => 'You can check the children from the day of the event. You can print the list now.',
                !$started => 'Check who has arrived. When the event starts, at ' . $event->starts_at->format('g:i A') . ', you can also mark who is not there.',
                default => 'Check who is in the event. The parent gets an email as soon as you save.',
            }" />
            <div class="white_card_body">
                @if ($registrations->isEmpty())
                    <p class="mb-0">No children are registered yet.</p>
                @else
                    <form id="mark" action="{{ route('posterity.attendance.store', $event) }}" method="POST" data-attendance-form
                        data-confirm="Save and email the parents?" data-confirm-button="Save and email">@csrf</form>
                    <div class="attendance-tools">
                        <input type="search" class="form-control" placeholder="Find a child or parent" aria-label="Find a child or parent" data-attendance-search>
                        @if ($started && $unmarked->isNotEmpty())
                            <button type="button" class="staff-btn staff-btn--plain" data-attendance-rest>Others are not in the event</button>
                        @endif
                    </div>
                    <div class="ministry-table ministry-table--cards">
                        <table class="table">
                            <thead>
                                <tr><th>Child</th><th>Parent</th><th>Emergency contact</th><th>In the event?</th><th class="attendance-email">Email to parent</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($registrations as $registration)
                                    @php
                                        $child = $registration->participant;
                                        $attendance = $registration->attendance;
                                    @endphp
                                    <tr data-find="{{ mb_strtolower($child->name . ' ' . $child->guardian->name) }}">
                                        <td>
                                            <a href="{{ route('posterity.participants.show', $child) }}">{{ $child->name }}</a>, {{ $child->age() }}
                                            @if ($child->medical_notes)
                                                <br><span class="staff-tag staff-tag--primary">Medical notes</span>
                                            @endif
                                        </td>
                                        <td data-title="Parent">{{ $child->guardian->name }}<br>{{ $child->guardian->email }}</td>
                                        <td data-title="Emergency contact">{{ $child->emergency_contact }}<br><a href="tel:{{ preg_replace('/[^0-9+]/', '', $child->emergency_number) }}">{{ $child->emergency_number }}</a></td>
                                        <td data-title="In the event?">
                                            @if ($attendance)
                                                @php
                                                    $other = $attendance->status === 'present' ? 'absent' : 'present';
                                                @endphp
                                                <form action="{{ route('posterity.attendance.update', $attendance) }}" method="POST" class="attendance-marked"
                                                    data-confirm="Change {{ $child->name }} to {{ $choices[$other] }}?" data-confirm-text="The parent gets a new email." data-confirm-button="Change">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="{{ $other }}">
                                                    <span @class(['staff-tag', $other === 'absent' ? 'staff-tag--good' : 'staff-tag--primary'])>{{ $choices[$attendance->status] }}</span>
                                                    @if ($other === 'absent' ? $started : $registration->consent)
                                                        <button type="submit" class="staff-btn staff-btn--plain" aria-label="Change {{ $child->name }} to {{ strtolower($choices[$other]) }}">Change</button>
                                                    @endif
                                                </form>
                                                <small class="staff-hint">{{ $attendance->checkedBy() }}</small>
                                            @else
                                                <div class="attendance-choice" role="radiogroup" aria-label="Is {{ $child->name }} in the event?">
                                                    @foreach ($choices as $value => $label)
                                                        <label class="attendance-choice--{{ $value }}">
                                                            <input type="radio" form="mark" name="attendance[{{ $registration->id }}]" value="{{ $value }}"
                                                                @disabled(!$open || ($value === 'present' ? !$registration->consent : !$started))
                                                                @checked(old("attendance.{$registration->id}") === $value)>
                                                            <span>{{ $label }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                                @unless ($registration->consent)
                                                    <small class="staff-hint">The parent has to give permission in their account first.</small>
                                                @endunless
                                            @endif
                                        </td>
                                        <td data-title="Email to parent" class="attendance-email">{{ $attendance?->notifications->sortBy('id')->last()?->stateLabel() ?? 'None' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-3 mb-0" data-attendance-none hidden>No child or parent with this name.</p>
                    @if ($open && $unmarked->isNotEmpty())
                        <div class="attendance-save">
                            <span role="status" data-attendance-count></span>
                            <button type="reset" form="mark" class="staff-btn staff-btn--plain">Clear</button>
                            <button type="submit" form="mark" class="staff-btn staff-btn--primary"><i class="fas fa-check"></i> Save and email parents</button>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <x-sweet-alert entity="Attendance" />
    </div>
@endsection

@include('includes.ministry.assets')
