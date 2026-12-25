@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Users" />

        <x-white-card title="User" :create-route="route('staff.users.create')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or email',
        ]">
            <x-ui.table :rows="$users" empty="No users found."
                :headings="['Name', 'Email', 'Role', 'Ministry', 'Leader', 'Actions' => 'staff-actions']">
                @foreach ($users as $user)
                    <tr data-label="{{ $user->name }}">
                        <td class="name">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="staff-tag">{{ ucfirst(strtolower($user->roletype)) }}</span></td>
                        <td>{{ $user->ministry?->name }}</td>
                        <td>{{ $user->leader?->name }}</td>
                        <x-staff.row-actions :edit="$user->roletype === 'PASTOR' ? null : route('staff.users.edit', $user)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="User" />
    </div>
@endsection
