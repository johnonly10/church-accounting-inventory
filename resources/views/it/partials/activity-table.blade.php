{{-- Needs $logs. Used by the dashboard, the login activities and the activity logs --}}
<x-ui.table :rows="$logs" :item="$item ?? 'activity'" empty="No activity found." :headings="['Name', 'Email', 'Activity', 'Internet address', 'Browser and device', 'When', 'Status']">
    @foreach ($logs as $log)
        @php
            $person = $log->person();
            $outcome = $log->outcome();
        @endphp
        <tr>
            <td class="name">{{ $person?->name ?? ($log->user_id ? "Account {$log->user_id}" : 'Not signed in') }}</td>
            <td>{{ $person?->email ?? ($log->details['email'] ?? 'Unknown') }}</td>
            <td>
                {{ $log->label() }}
                @if ($log->subject_type && $log->subject_type !== 'User')
                    <small class="staff-hint">{{ Str::headline($log->subject_type) }} {{ $log->subject_id }}</small>
                @endif
                @unless ($log->isIntact())
                    <span class="staff-tag staff-tag--danger">Changed outside the site</span>
                @endunless
            </td>
            <td>{{ $log->ip_address ?? 'Unknown' }}</td>
            <td>{{ $log->details['device'] ?? 'Not saved' }}</td>
            <td>{{ $log->created_at->format('M j, Y, g:i A') }}</td>
            <td><span @class(['staff-tag', 'staff-tag--good' => $outcome === 'Success', 'staff-tag--warn' => $outcome === 'Failed', 'staff-tag--danger' => $outcome === 'Blocked'])>{{ $outcome }}</span></td>
        </tr>
    @endforeach
</x-ui.table>
