@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Add Category" home="Categories" :home-route="route('staff.categories.index')"
            :action="route('staff.categories.store')" submit="Save category">
            <x-staff.field name="code" label="Code" required />
            <x-staff.field name="name" label="Name" required />
            <x-staff.field name="type" label="Type" :options="\App\Models\Staff\Category::getTypeOptions()" placeholder="Select a type" required />
        </x-staff.form-page>

        <x-sweet-alert entity="Category" />
    </div>
@endsection
