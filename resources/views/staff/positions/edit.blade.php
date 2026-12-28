@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Position" home="Positions" :home-route="route('leader.positions.index')"
            :action="route('leader.positions.update', $position->id)" method="PUT" submit="Save position">
            <x-staff.field name="name" label="Name" :value="$position->name" required wide />
        </x-staff.form-page>

        <x-sweet-alert entity="Position" />
    </div>
@endsection
