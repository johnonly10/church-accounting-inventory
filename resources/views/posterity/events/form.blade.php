@extends('layouts.posterity')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page :title="$event ? 'Edit Event' : 'Add Event'" home="Events" :home-route="route('posterity.events.index')"
            :action="$event ? route('posterity.events.update', $event) : route('posterity.events.store')" :method="$event ? 'PUT' : 'POST'"
            :note="$event ? 'When you change the time or the place, the parents get an email.' : 'Parents see the event in their account when registration is open.'">
            <x-staff.field name="name" label="Name" :value="$event?->name" placeholder="Children's camp" maxlength="255" required />
            <x-staff.field name="location" label="Place" :value="$event?->location" maxlength="255" required />
            <x-staff.field name="starts_at" label="Start" type="datetime-local" :value="$event?->starts_at->format('Y-m-d\TH:i')" required />
            <x-staff.field name="ends_at" label="End" type="datetime-local" :value="$event?->ends_at->format('Y-m-d\TH:i')" required />
            <x-staff.field name="min_age" label="Youngest age" type="number" :value="$event?->min_age" min="0" max="21" placeholder="No limit" />
            <x-staff.field name="max_age" label="Oldest age" type="number" :value="$event?->max_age" min="0" max="21" placeholder="No limit" />
            <x-staff.field name="capacity" label="Places" type="number" :value="$event?->capacity" min="1" max="10000" placeholder="No limit" />
            <x-staff.field name="is_open" label="Registration" :value="(int) $event?->is_open" :options="[1 => 'Open', 0 => 'Closed']" required />
            <x-staff.textarea name="description" label="Description for parents" :value="$event?->description" :maxlength="5000" />
        </x-staff.form-page>

        <x-sweet-alert entity="Event" />
    </div>
@endsection
