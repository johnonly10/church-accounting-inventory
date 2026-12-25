@extends('layouts.music')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page :title="$event ? 'Edit Music Event' : 'Post Music Event'" home="Events and Lineups" :home-route="route('music.events.index')"
            :action="$event ? route('music.events.update', $event) : route('music.events.store')" :method="$event ? 'PUT' : 'POST'"
            :note="$event ? 'New people in the team get an email. When you change the time, everyone gets an email, also the dancers and the media team. When you change the practices, the team gets an email with the new dates.' : 'Everyone in the team gets an email about the event, and an email with the practices, their role and the songs. The dance ministry sees this event too.'"
            :submit="$event ? 'Save' : 'Post'" :data-availability="route('music.availability')" :data-event="$event?->id">
            <x-staff.field name="name" label="Name" :value="$event?->name" placeholder="Sunday service" maxlength="255" required />
            <x-staff.field name="event_id" label="Church event" :value="$event?->event_id" :options="$churchEvents" placeholder="No church event" hint="Optional. Choose it when this is for an event on the website." />
            <x-staff.field name="starts_at" label="Start" type="datetime-local" :value="$event?->starts_at->format('Y-m-d\TH:i')" required />
            <x-staff.field name="ends_at" label="End" type="datetime-local" :value="$event?->ends_at->format('Y-m-d\TH:i')" required />
            <x-staff.field name="location" label="Place" :value="$event?->location" maxlength="255" />
            <x-staff.textarea name="notes" label="Notes" :value="$event?->notes" />

            @include('music.events.partials.post')
        </x-staff.form-page>

        <x-sweet-alert entity="Music Event" />
    </div>
@endsection

@include('includes.ministry.assets')
