@extends('layouts.media')

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page :title="$task ? 'Edit Task' : 'Add Task'" home="Tasks" :home-route="route('media.tasks.index')"
            :action="$task ? route('media.tasks.update', $task) : route('media.tasks.store')" :method="$task ? 'PUT' : 'POST'">
            <x-staff.field name="title" label="Task" :value="$task?->title" placeholder="Make the poster" maxlength="255" required />
            <x-staff.field name="user_id" label="Person" :value="$task?->user_id" :options="$people" placeholder="Nobody yet" />
            <x-staff.field name="event_id" label="Event" :value="$task?->event_id" :options="$events" placeholder="No event" />
            <x-staff.field name="due_at" label="Last day" type="datetime-local" :value="$task?->due_at?->format('Y-m-d\TH:i')" />
            <x-staff.field name="status" label="Status" :value="$task?->status ?? 'open'" :options="\App\Models\Media\MediaTask::getStatusOptions()" required />
            <x-staff.textarea name="description" label="Description" :value="$task?->description" />
        </x-staff.form-page>

        <x-sweet-alert entity="Task" />
    </div>
@endsection
