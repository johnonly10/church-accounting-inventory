@extends('layouts.' . $area)

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page :title="$practice ? 'Edit Practice' : 'Add Practice'" home="Practices" :home-route="route($area . '.practices.index')"
            :action="$practice ? route($area . '.practices.update', $practice) : route($area . '.practices.store')" :method="$practice ? 'PUT' : 'POST'"
            note="Everyone who is expected gets an email. With an event, those are the people assigned to it. Without one, or when nobody is assigned yet, it is the whole ministry.">
            <x-staff.field name="starts_at" label="Start" type="datetime-local" :value="$practice?->starts_at->format('Y-m-d\TH:i')" required />
            <x-staff.field name="ends_at" label="End" type="datetime-local" :value="$practice?->ends_at->format('Y-m-d\TH:i')" required />
            <x-staff.field name="location" label="Place" :value="$practice?->location" maxlength="255" required />
            <x-staff.field name="music_event_id" label="For this event" :value="$practice?->music_event_id ?? request()->integer('event')" :options="$events" placeholder="No event" />
            <x-staff.textarea name="notes" label="Notes" :value="$practice?->notes" />
        </x-staff.form-page>

        <x-sweet-alert entity="Practice" />
    </div>
@endsection
