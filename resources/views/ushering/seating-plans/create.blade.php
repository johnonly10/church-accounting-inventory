@extends('layouts.ushering')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Add Seating Plan" home="Seating Plans" :home-route="route('ushering.seating-plans.index')"
            :action="route('ushering.seating-plans.store')" submit="Save plan">
            @include('ushering.seating-plans.partials.form', ['plan' => null])
        </x-staff.form-page>
    </div>
@endsection
