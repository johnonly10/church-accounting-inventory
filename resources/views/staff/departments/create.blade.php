@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Add Department" home="Departments" :home-route="route('leader.departments.index')"
            :action="route('leader.departments.store')" submit="Save department">
            <x-staff.field name="name" label="Name" required wide />
        </x-staff.form-page>

        <x-sweet-alert entity="Department" />
    </div>
@endsection
