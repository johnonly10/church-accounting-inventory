@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Expense" home="Expenses" :home-route="route('staff.expenses.index')"
            :action="route('staff.expenses.update', $expense->id)" method="PUT" submit="Save expense" :record="$expense">
            <x-staff.field name="date" label="Date" type="date" :value="$expense->date->format('Y-m-d')" required />
            <x-staff.field name="category_id" label="Category" :value="$expense->category_id" :options="$categories->mapWithKeys(fn($c) => [$c->id => $c->code . ' - ' . $c->name])" placeholder="Select a category" required />
            <x-staff.field name="name" label="Name" :value="$expense->name" required />
            <x-staff.field name="description" label="Description" :value="$expense->description" placeholder="Optional" />
            <x-staff.field name="amount" label="Amount" :value="$expense->amount" type="number" min="0" step="0.01" inputmode="decimal" placeholder="0.00" required />
            <x-staff.field name="paid" label="Paid by" :value="$expense->paid" :options="\App\Models\Staff\Expense::getPaidOptions()" placeholder="Select how it was paid" required />
        </x-staff.form-page>

        <x-sweet-alert entity="Expense" />
    </div>
@endsection
