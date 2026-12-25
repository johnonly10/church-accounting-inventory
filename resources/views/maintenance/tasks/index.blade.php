@extends('layouts.maintenance')

@section('content')
    <div class="container-fluid p-0">
        <x-page-title title="Tasks" />

        <x-white-card title="Task" :create-route="route('maintenance.tasks.create')" :showFilters="true" :filterProps="[
            'searchPlaceholder' => 'Task or place',
            'filter1Label' => 'Status',
            'filter1Name' => 'status',
            'filter1Options' => \App\Models\Maintenance\MaintenanceTask::getStatusOptions(),
        ]">
            <x-ui.table :rows="$tasks" empty="No tasks found." :headings="['Task', 'Place', 'Priority', 'People', 'Last day', 'Status', 'Actions' => 'staff-actions']">
                @foreach ($tasks as $task)
                    <tr data-label="{{ $task->title }}">
                        <td class="name"><a href="{{ route('maintenance.tasks.show', $task) }}">{{ $task->title }}</a></td>
                        <td>{{ $task->location ?? 'Not set' }}</td>
                        <td>{{ $task->priorityLabel() }}</td>
                        <td>{{ $task->assignments->pluck('user.name')->join(', ') ?: 'Nobody yet' }}</td>
                        <td>@include('includes.ministry.due')</td>
                        <td>@include('includes.ministry.task-status')</td>
                        <x-staff.row-actions :edit="route('maintenance.tasks.edit', $task)" :delete="route('maintenance.tasks.destroy', $task)" />
                    </tr>
                @endforeach
            </x-ui.table>
        </x-white-card>

        <x-sweet-alert entity="Task" />
    </div>
@endsection
