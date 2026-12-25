@extends('layouts.ushering')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page title="Edit Seating Plan" home="Seating Plans" :home-route="route('ushering.seating-plans.index')"
            :action="route('ushering.seating-plans.update', $plan)" method="PUT" submit="Save changes" :record="$plan">
            @include('ushering.seating-plans.partials.form')
        </x-staff.form-page>
    </div>
@endsection
