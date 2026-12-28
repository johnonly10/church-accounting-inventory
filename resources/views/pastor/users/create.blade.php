@extends('layouts.pastor')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Add User" home="Users" :home-route="route('pastor.users.index')" :action="route('pastor.users.store')"
            submit="Save user">
            <x-staff.field name="name" label="Full name" required />
            <x-staff.field name="email" label="Email" type="email" autocomplete="off" required />

            <x-staff.field name="roletype" label="Role" :options="\App\Models\User::getRoleOptions()"
                placeholder="Select a role" wide required
                hint="Pastor: this dashboard and every user. Staff: finance, reports and people. Leader: events, Pepsol and messages. Member: own lessons and profile." />

            <h2 class="staff-section-title">Church details</h2>
            <x-staff.field name="department_id" label="Department" :options="$departments->pluck('name', 'id')"
                placeholder="None" />
            <x-staff.field name="ministry_id" label="Ministry" :options="$ministries->pluck('name', 'id')"
                placeholder="None" />
            <x-staff.field name="leader_id" label="Assigned leader" :options="$leaders->mapWithKeys(fn($l) => [$l->id => $l->name . ' (' . $l->cell_name . ')'])"
                placeholder="None" />
            <x-staff.field name="position_id" label="Position" :options="$positions->pluck('name', 'id')"
                placeholder="None" />

            <h2 class="staff-section-title">Password</h2>
            <x-staff.field name="password" label="Password" type="password" autocomplete="new-password" minlength="8"
                pattern="(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}"
                title="At least 8 characters, with an uppercase letter, a number and a special character"
                hint="At least 8 characters, with an uppercase letter, a number and a special character." required />
            <x-staff.field name="password_confirmation" label="Confirm password" type="password"
                autocomplete="new-password" required />

            <div class="form-check staff-field--wide">
                <input class="form-check-input" type="checkbox" id="show_password">
                <label class="form-check-label" for="show_password">Show passwords</label>
            </div>
            <h2 class="staff-section-title">Is it you?</h2>
            <x-staff.field name="current_password" label="Your own password" type="password" autocomplete="current-password"
                hint="Needed for every role except Member." />
        </x-staff.form-page>

        <x-sweet-alert entity="User" />
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const password = document.getElementById('password');
            const confirmation = document.getElementById('password_confirmation');

            function checkMatch() {
                const mismatch = confirmation.value !== '' && confirmation.value !== password.value;
                confirmation.setCustomValidity(mismatch ? 'The passwords do not match.' : '');
            }

            password.addEventListener('input', checkMatch);
            confirmation.addEventListener('input', checkMatch);

            document.getElementById('show_password').addEventListener('change', function() {
                password.type = confirmation.type = this.checked ? 'text' : 'password';
            });
        })();
    </script>
@endpush
