@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Add Ministry" home="Ministries" :home-route="route('staff.ministries.index')"
            :action="route('staff.ministries.store')" submit="Save ministry">
            <x-staff.field name="name" label="Name" required wide />
        </x-staff.form-page>

        <x-sweet-alert entity="Ministry" />
    </div>
@endsection
