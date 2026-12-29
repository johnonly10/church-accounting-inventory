@extends('layouts.it')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="User Monitoring" />

        <x-white-card title="User" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or email',
            'dateFromLabel' => 'Registered from',
            'dateToLabel' => 'Registered to',
            'periods' => ['today' => 'Today', 'last-7' => 'Last 7 days', 'last-30' => 'Last 30 days'],
            'filter1Label' => 'Role',
            'filter1Name' => 'roletype',
            'filter1Options' => \App\Models\User::getRoleOptions(),
            'filter2Label' => 'Status',
            'filter2Name' => 'status',
            'filter2Options' => \App\Http\Services\IT\UserMonitoringService::STATUSES,
            'filter3Label' => 'Order',
            'filter3Empty' => 'Newest',
            'filter3Name' => 'order',
            'filter3Options' => \App\Http\Services\IT\UserMonitoringService::ORDERS,
        ]">
            <x-ui.table :rows="$users" item="user" empty="No users found."
                :headings="['ID', 'Name', 'Email', 'Role', 'Registered', 'Last sign-in', 'Status', 'Actions' => 'staff-actions']">
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td class="name">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="staff-tag">{{ $user->roleLabel() }}</span></td>
                        <td>{{ $user->created_at?->format('M j, Y, g:i A') ?? 'Unknown' }}</td>
                        <td>{{ $user->last_login?->format('M j, Y, g:i A') ?? 'Not yet' }}</td>
                        <td><span @class(['staff-tag', 'staff-tag--good' => $user->email_verified_at, 'staff-tag--warn' => !$user->email_verified_at])>{{ $user->email_verified_at ? 'Confirmed' : 'Email not confirmed' }}</span></td>
                        <td class="staff-actions"><a href="{{ route('it.activity.index', ['search' => $user->name]) }}" class="staff-btn staff-btn--link">Activity</a></td>
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="User" />
    </div>
@endsection

@include('includes.it.assets')
