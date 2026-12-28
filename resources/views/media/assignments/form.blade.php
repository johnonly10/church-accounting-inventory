@extends('layouts.media')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page :title="$assignment ? 'Edit Assignment' : 'Add Assignment'" home="Assignments" :home-route="route('media.assignments.index')"
            :action="$assignment ? route('media.assignments.update', $assignment) : route('media.assignments.store')" :method="$assignment ? 'PUT' : 'POST'"
            note="The person gets an email.">
            <x-staff.field name="event_id" label="Event" :value="$assignment?->music_event_id ? 'service-' . $assignment->music_event_id : ($assignment?->event_id ?? request()->query('event'))" :options="$events" required
                :hint="$events->isEmpty() ? 'There are no coming events.' : null" />
            <x-staff.field name="user_id" label="Person" :value="$assignment?->user_id" :options="$people" required />
            <x-staff.field name="duty" label="Duty" :value="$assignment?->duty" list="duties" placeholder="Camera" maxlength="100" required />
            <x-staff.field name="notes" label="Notes" :value="$assignment?->notes" maxlength="255" />
            <datalist id="duties">
                @foreach ($duties as $duty)
                    <option value="{{ $duty }}"></option>
                @endforeach
            </datalist>
        </x-staff.form-page>

        <x-sweet-alert entity="Assignment" />
    </div>
@endsection
