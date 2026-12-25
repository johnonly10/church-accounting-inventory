@extends('layouts.staff')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Denomination" home="Denominations" :home-route="route('staff.revenue-cash-counts.index')"
            :action="route('staff.revenue-cash-counts.update', $revenueCashCount->id)" method="PUT" submit="Save denomination" :record="$revenueCashCount">
            <x-staff.field name="date" label="Date" type="date" :value="$revenueCashCount->date?->format('Y-m-d')" required />
            <x-staff.field name="revenue_type_id" label="Revenue type" :value="$revenueCashCount->revenue_type_id" :options="$revenueTypes->pluck('name', 'id')"
                placeholder="Select a type" required />

            @include('staff.revenue-denomination.partials.counts', ['count' => $revenueCashCount])
        </x-staff.form-page>

        <x-sweet-alert entity="Denomination" />
    </div>
@endsection
