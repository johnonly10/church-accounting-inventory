@extends('layouts.pastor')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit User" home="Users" :home-route="route('pastor.users.index')" :action="route('pastor.users.update', $user)"
            method="PUT" submit="Save user">
            <x-staff.field name="name" label="Full name" :value="$user->name" required />
            <x-staff.field name="email" label="Email" type="email" :value="$user->email" autocomplete="off" required />

            @if ($user->is(auth()->user()))
                <div class="staff-field staff-field--wide">
                    <label class="form-label" for="own_role">Role</label>
                    <input type="text" id="own_role" class="form-control" value="{{ \App\Models\User::getRoleOptions()[$user->roletype] }}" readonly>
                    <small class="staff-hint">You cannot change your own role. Another pastor can do it.</small>
                </div>
            @else
                <x-staff.field name="roletype" label="Role" :value="$user->roletype" :options="\App\Models\User::getRoleOptions()"
                    placeholder="Select a role" wide required
                    hint="Pastor: this dashboard and every user. Staff: finance, reports and people. Leader: events, Pepsol and messages. Member: own lessons and profile." />
            @endif

            <h2 class="staff-section-title">Church details</h2>
            <x-staff.field name="department_id" label="Department" :value="$user->department_id" :options="$departments->pluck('name', 'id')"
                placeholder="None" />
            <x-staff.field name="ministry_id" label="Ministry" :value="$user->ministry_id" :options="$ministries->pluck('name', 'id')"
                placeholder="None" />
            <x-staff.field name="leader_id" label="Assigned leader" :value="$user->leader_id" :options="$leaders->mapWithKeys(fn($l) => [$l->id => $l->name . ' (' . $l->cell_name . ')'])"
                placeholder="None" />
            <x-staff.field name="position_id" label="Position" :value="$user->position_id" :options="$positions->pluck('name', 'id')"
                placeholder="None" />
            <h2 class="staff-section-title">Is it you?</h2>
            <x-staff.field name="current_password" label="Your own password" type="password" autocomplete="current-password"
                hint="Only needed when you change the role or the email address." />
        </x-staff.form-page>

        <x-sweet-alert entity="User" />
    </div>
@endsection
