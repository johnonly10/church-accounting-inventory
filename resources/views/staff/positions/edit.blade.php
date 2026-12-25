@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Position" home="Positions" :home-route="route('staff.positions.index')"
            :action="route('staff.positions.update', $position->id)" method="PUT" submit="Save position">
            <x-staff.field name="name" label="Name" :value="$position->name" required wide />
        </x-staff.form-page>

        <x-sweet-alert entity="Position" />
    </div>
@endsection
