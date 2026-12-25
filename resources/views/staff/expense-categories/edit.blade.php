@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Expense Category" home="Expense Categories" :home-route="route('staff.expense-categories.index')"
            :action="route('staff.expense-categories.update', $expenseCategory->id)" method="PUT" submit="Save expense category">
            <x-staff.field name="code" label="Code" :value="$expenseCategory->code" required />
            <x-staff.field name="name" label="Name" :value="$expenseCategory->name" required />
        </x-staff.form-page>

        <x-sweet-alert entity="Expense Category" />
    </div>
@endsection
