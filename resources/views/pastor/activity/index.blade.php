@extends('layouts.pastor')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Activity Log" />

        <x-white-card title="Activity" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Person, reference or internet address',
            'filter1Label' => 'What',
            'filter1Name' => 'action',
            'filter1Options' => \App\Models\Security\AuditLog::ACTIONS,
        ]">
            <x-ui.table :rows="$logs" empty="Nothing found." :headings="['When', 'Who', 'What', 'Record', 'Details', 'From']">
                @foreach ($logs as $log)
                    <tr>
                        <td class="name">{{ $log->created_at->format('M j, Y, g:i A') }}</td>
                        <td>{{ $log->user?->name ?? ($log->user_id ? "Account {$log->user_id}" : 'Not signed in') }}
                            @if ($log->role)
                                <small class="staff-hint d-block">{{ \App\Models\User::getRoleOptions()[$log->role] ?? $log->role }}</small>
                            @endif
                        </td>
                        <td>{{ $log->label() }}
                            @unless ($log->isIntact())
                                <span class="staff-tag">Changed outside the site</span>
                            @endunless
                        </td>
                        <td>{{ $log->subject_type ? \Illuminate\Support\Str::headline($log->subject_type) . " {$log->subject_id}" : '' }}</td>
                        <td>
                            @foreach ($log->details ?? [] as $name => $value)
                                <small class="d-block">{{ \Illuminate\Support\Str::headline($name) }}: {{ is_array($value) ? implode(', ', $value) : $value }}</small>
                            @endforeach
                        </td>
                        <td>{{ $log->ip_address }}<small class="staff-hint d-block">{{ $log->reference }}</small></td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>
    </div>
@endsection
