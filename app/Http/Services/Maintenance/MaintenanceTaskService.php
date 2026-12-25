<?php

namespace App\Http\Services\Maintenance;

use App\Models\Maintenance\MaintenanceTask;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class MaintenanceTaskService
{
    public function getPaginatedTasks(Request $request)
    {
        return MaintenanceTask::with('assignments.user')
            ->when($request->filled('search'), fn($query) => $query->where(fn($q) => $q
                ->where('title', 'like', "%{$request->search}%")
                ->orWhere('location', 'like', "%{$request->search}%")))
            ->when($request->filled('status'), fn($query) => $query->where('status', $request->input('status')))
            ->byUrgency()
            ->paginate(10)
            ->withQueryString();
    }

    public function urgent(int $limit = 5): Collection
    {
        return MaintenanceTask::unfinished()->orderByRaw("CASE WHEN priority = 'urgent' THEN 0 ELSE 1 END")->byUrgency()->limit($limit)->get();
    }

    public function countUnfinished(): int
    {
        return MaintenanceTask::unfinished()->count();
    }

    public function countUrgent(): int
    {
        return MaintenanceTask::unfinished()->where('priority', 'urgent')->count();
    }

    public function countLate(): int
    {
        return MaintenanceTask::unfinished()->where('due_at', '<', now())->count();
    }

    public function countWithoutPeople(): int
    {
        return MaintenanceTask::unfinished()->doesntHave('assignments')->count();
    }

    public function statusBars(): array
    {
        $counts = MaintenanceTask::toBase()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return collect(MaintenanceTask::getStatusOptions())
            ->map(fn($label, $status) => ['label' => $label, 'total' => $counts[$status] ?? 0, 'of' => $counts->sum()])
            ->values()
            ->all();
    }

    public function create(array $data): MaintenanceTask
    {
        return MaintenanceTask::create($data);
    }

    public function update(MaintenanceTask $task, array $data): void
    {
        $task->update($data);
    }

    public function delete(MaintenanceTask $task): void
    {
        $task->delete();
    }

    public function forUser(User $user): Collection
    {
        return MaintenanceTask::unfinished()
            ->whereHas('assignments', fn($query) => $query->where('user_id', $user->id))
            ->byUrgency()
            ->get();
    }
}
