@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Add Expense Category" home="Expense Categories" :home-route="route('staff.expense-categories.index')"
            :action="route('staff.expense-categories.store')" submit="Save expense category">
            <x-staff.field name="code" label="Code" required />
            <x-staff.field name="name" label="Name" required />
        </x-staff.form-page>

        <x-sweet-alert entity="Expense Category" />
    </div>
@endsection
