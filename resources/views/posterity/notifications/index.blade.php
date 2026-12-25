@extends('layouts.posterity')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Emails to Parents" />

        <x-white-card title="Email" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Child',
            'filter1Label' => 'Status',
            'filter1Name' => 'state',
            'filter1Options' => \App\Models\Posterity\PosterityAttendanceNotification::getStateOptions(),
        ]">
            <x-ui.table :rows="$notifications" empty="No emails found." :headings="['Child', 'Event', 'Message', 'Parent or guardian', 'Status', 'Actions' => 'staff-actions']">
                @foreach ($notifications as $notification)
                    @php
                        $registration = $notification->attendance->registration;
                    @endphp
                    <tr>
                        <td>{{ $registration->participant->name }}</td>
                        <td>{{ $registration->event->name }}</td>
                        <td>{{ ucfirst($notification->attendance_status) }}</td>
                        <td>{{ $notification->user->name }}<br>{{ $notification->user->email }}</td>
                        <td>
                            <span @class(['staff-tag', 'staff-tag--good' => $notification->state === 'sent', 'staff-tag--primary' => $notification->state === 'failed'])>{{ $notification->stateLabel() }}</span>
                            @if ($notification->sent_at)
                                <br>{{ $notification->sent_at->format('M j, Y, g:i A') }}
                            @endif
                        </td>
                        <td class="staff-actions">
                            @if ($notification->state !== 'sent' && $notification->attendance_status === $notification->attendance->status)
                                <form action="{{ route('posterity.notifications.resend', $notification) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="staff-btn staff-btn--plain" aria-label="Send the email about {{ $registration->participant->name }} again">Send again</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Email" />
    </div>
@endsection
