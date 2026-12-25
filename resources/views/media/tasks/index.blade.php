@extends('layouts.media')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Tasks" />

        <x-white-card title="Task" :create-route="route('media.tasks.create')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Task or person',
            'filter1Label' => 'Status',
            'filter1Name' => 'status',
            'filter1Options' => \App\Models\Media\MediaTask::getStatusOptions(),
        ]">
            <x-ui.table :rows="$tasks" empty="No tasks found." :headings="['Task', 'Person', 'Event', 'Last day', 'Status', 'Actions' => 'staff-actions']">
                @foreach ($tasks as $task)
                    <tr data-label="{{ $task->title }}">
                        <td class="name">{{ $task->title }}</td>
                        <td>{{ $task->user?->name ?? 'Nobody yet' }}</td>
                        <td>{{ $task->event?->name ?? 'No event' }}</td>
                        <td>@include('includes.ministry.due')</td>
                        <td>@include('includes.ministry.task-status')</td>
                        <x-staff.row-actions :edit="route('media.tasks.edit', $task)" :delete="route('media.tasks.destroy', $task)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Task" />
    </div>
@endsection
