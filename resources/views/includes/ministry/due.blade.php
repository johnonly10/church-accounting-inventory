{{-- The last day of a task. Needs $task. --}}
{{ $task->due_at?->format('M j, Y, g:i A') ?? 'None' }}{{ $task->isLate() ? ' (late)' : '' }}
