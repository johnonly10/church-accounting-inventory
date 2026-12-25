@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit User" home="Users" :home-route="route('staff.users.index')" :action="route('staff.users.update', $user)"
            method="PUT" submit="Save user" note="The name and email can only be seen here. Staff cannot change them.">
            <div class="staff-field">
                <label class="form-label" for="user_name">Full name</label>
                <input type="text" id="user_name" class="form-control" value="{{ $user->name }}" readonly>
            </div>
            <div class="staff-field">
                <label class="form-label" for="user_email">Email</label>
                <input type="email" id="user_email" class="form-control" value="{{ $user->email }}" readonly>
            </div>

            <x-staff.field name="department_id" label="Department" :value="$user->department_id" :options="$departments->pluck('name', 'id')"
                placeholder="None" />
            <x-staff.field name="ministry_id" label="Ministry" :value="$user->ministry_id" :options="$ministries->pluck('name', 'id')"
                placeholder="None" />
            <x-staff.field name="leader_id" label="Assigned leader" :value="$user->leader_id" :options="$leaders->mapWithKeys(fn($l) => [$l->id => $l->name . ' (' . $l->cell_name . ')'])"
                placeholder="None" />
            <x-staff.field name="position_id" label="Position" :value="$user->position_id" :options="$positions->pluck('name', 'id')"
                placeholder="Select a position" required />
        </x-staff.form-page>

        <x-sweet-alert entity="User" />
    </div>
@endsection
