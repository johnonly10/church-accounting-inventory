@extends('layouts.maintenance')

@php
    use App\Models\Maintenance\MaintenanceTask;
@endphp

@section('content')
    <div class="container-fluid p-0">
        <x-staff.form-page :title="$task ? 'Edit Task' : 'Add Task'" home="Tasks" :home-route="route('maintenance.tasks.index')"
            :action="$task ? route('maintenance.tasks.update', $task) : route('maintenance.tasks.store')" :method="$task ? 'PUT' : 'POST'"
            :note="$task ? null : 'After you save, choose who works on it.'">
            <x-staff.field name="title" label="Task" :value="$task?->title" placeholder="Fix the light in the hall" maxlength="255" required />
            <x-staff.field name="location" label="Place" :value="$task?->location" maxlength="255" />
            <x-staff.field name="priority" label="Priority" :value="$task?->priority ?? 'normal'" :options="MaintenanceTask::getPriorityOptions()" required />
            <x-staff.field name="due_at" label="Last day" type="datetime-local" :value="$task?->due_at?->format('Y-m-d\TH:i')" />
            @if ($task)
                <x-staff.field name="status" label="Status" :value="$task->status" :options="MaintenanceTask::getStatusOptions()" required />
            @endif
            <x-staff.textarea name="description" label="Description" :value="$task?->description" />
        </x-staff.form-page>

        <x-sweet-alert entity="Task" />
    </div>
@endsection
