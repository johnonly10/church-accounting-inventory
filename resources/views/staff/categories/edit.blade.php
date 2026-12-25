@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Category" home="Categories" :home-route="route('staff.categories.index')"
            :action="route('staff.categories.update', $category->id)" method="PUT" submit="Save category">
            <x-staff.field name="code" label="Code" :value="$category->code" required />
            <x-staff.field name="name" label="Name" :value="$category->name" required />
            <x-staff.field name="type" label="Type" :value="$category->type" :options="\App\Models\Staff\Category::getTypeOptions()" placeholder="Select a type" required />
        </x-staff.form-page>

        <x-sweet-alert entity="Category" />
    </div>
@endsection
