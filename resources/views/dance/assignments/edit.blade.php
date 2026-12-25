@extends('layouts.dance')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page :title="'Dance of ' . $assignment->user->name" :home="$assignment->musicEvent->name" :home-route="route('dance.assignments.show', $assignment->musicEvent)"
            :action="route('dance.assignments.update', $assignment)" method="PUT">
            @include('dance.assignments.partials.fields', ['event' => $assignment->musicEvent])
        </x-staff.form-page>

        <x-sweet-alert entity="Assignment" />
    </div>
@endsection
