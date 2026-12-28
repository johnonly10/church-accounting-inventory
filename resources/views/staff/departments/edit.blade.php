@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Department" home="Departments" :home-route="route('leader.departments.index')"
            :action="route('leader.departments.update', $department->id)" method="PUT" submit="Save department">
            <x-staff.field name="name" label="Name" :value="$department->name" required wide />
        </x-staff.form-page>

        <x-sweet-alert entity="Department" />
    </div>
@endsection
