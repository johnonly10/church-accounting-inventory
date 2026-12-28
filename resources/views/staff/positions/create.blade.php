@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Add Position" home="Positions" :home-route="route('leader.positions.index')"
            :action="route('leader.positions.store')" submit="Save position">
            <x-staff.field name="name" label="Name" required wide />
        </x-staff.form-page>

        <x-sweet-alert entity="Position" />
    </div>
@endsection
