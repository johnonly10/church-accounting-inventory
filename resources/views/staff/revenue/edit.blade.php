@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Revenue" home="Revenue" :home-route="route('staff.revenues.index')"
            :action="route('staff.revenues.update', $revenue->id)" method="PUT" submit="Save revenue" :record="$revenue">
            <x-staff.field name="collection_date" label="Collection date" type="date"
                :value="$revenue->revenueCollection->collection_date->format('Y-m-d')" required hint="Only this entry moves to the new date." />
            <x-staff.field name="revenue_type_id" label="Revenue type" :value="$revenue->revenue_type_id" :options="$revenueTypes->pluck('name', 'id')"
                placeholder="Select a type" required />
            <x-staff.field name="beneficiary" label="Beneficiary" :value="$revenue->beneficiary" :options="\App\Models\Staff\Revenue::getBeneficiaryOptions()"
                placeholder="Select a beneficiary" required />
            <x-staff.field name="payment_method" label="Payment" :value="$revenue->payment_method" :options="\App\Models\Staff\Revenue::getPaymentOptions()"
                placeholder="Select a payment method" required />
            <x-staff.field name="name" label="Name" :value="$revenue->name" placeholder="Optional" />
            <x-staff.field name="amount" label="Amount" type="number" :value="$revenue->amount" min="0" step="0.01"
                inputmode="decimal" required />
        </x-staff.form-page>

        <x-sweet-alert entity="Revenue" />
    </div>
@endsection
