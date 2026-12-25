@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Add Revenue Type" home="Revenue Types" :home-route="route('staff.revenue-types.index')"
            :action="route('staff.revenue-types.store')" submit="Save revenue type">
            <x-staff.field name="name" label="Name" required wide />
        </x-staff.form-page>

        <x-sweet-alert entity="Revenue Type" />
    </div>
@endsection
