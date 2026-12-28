{{-- How far a task is. Needs $task. --}}
<span @class([
    'staff-tag',
    'staff-tag--good' => $task->status === 'done',
    'staff-tag--primary' => $task->status === 'in_progress',
])>{{ $task->statusLabel() }}</span>
