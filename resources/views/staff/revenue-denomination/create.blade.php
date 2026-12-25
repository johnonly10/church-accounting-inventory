@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Add Denomination" home="Denominations" :home-route="route('staff.revenue-cash-counts.index')"
            :action="route('staff.revenue-cash-counts.store')" submit="Save denomination">
            <x-staff.field name="date" label="Date" type="date" :value="now('Asia/Manila')->toDateString()" required />
            <x-staff.field name="revenue_type_id" label="Revenue type" :options="$revenueTypes->pluck('name', 'id')"
                placeholder="Select a type" required />

            @include('staff.revenue-denomination.partials.counts')
        </x-staff.form-page>

        <x-sweet-alert entity="Denomination" />
    </div>
@endsection
