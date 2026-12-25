@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Users" />

        <x-white-card title="User" :create-route="route('staff.users.create')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Name or email',
        ]">
            <div id="ajax-results-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Ministry</th>
                            <th>Leader</th>
                            <th class="staff-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr data-label="{{ $user->name }}">
                                <td class="name">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="staff-tag">{{ ucfirst(strtolower($user->roletype)) }}</span></td>
                                <td>{{ $user->ministry?->name }}</td>
                                <td>{{ $user->leader?->name }}</td>
                                <x-staff.row-actions :edit="$user->roletype === 'PASTOR' ? null : route('staff.users.edit', $user)" />
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="staff-empty">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $users->links() }}
            </div>
        </x-white-card>

        <x-sweet-alert entity="User" />
    </div>
@endsection
