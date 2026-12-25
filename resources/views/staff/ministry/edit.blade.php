@extends('layouts.leader')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Ministry" home="Ministries" :home-route="route('leader.ministries.index')"
            :action="route('leader.ministries.update', $ministry->id)" method="PUT" submit="Save ministry">
            <x-staff.field name="name" label="Name" :value="$ministry->name" required wide />
        </x-staff.form-page>

        <x-sweet-alert entity="Ministry" />
    </div>
@endsection
