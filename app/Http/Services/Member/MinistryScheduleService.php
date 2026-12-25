<?php

namespace App\Http\Services\Member;

use App\Http\Services\Dance\DancePracticeService;
use App\Http\Services\Maintenance\MaintenanceTaskService;
use App\Http\Services\Media\MediaTaskService;
use App\Http\Services\Music\MusicPracticeService;
use App\Models\Maintenance\MaintenanceTask;
use App\Models\Media\MediaTask;
use App\Models\User;
use App\Models\Ushering\SeatingPlan;
use App\Models\Ushering\SeatingPlanFacilitator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Everything a member does for a ministry, from all ministries together.
 */
class MinistryScheduleService
{
    private const TASKS = [
        'media' => MediaTask::class,
        'maintenance' => MaintenanceTask::class,
    ];

    public function __construct(
        private MusicPracticeService $musicPractices,
        private DancePracticeService $dancePractices,
        private MediaTaskService $mediaTasks,
        private MaintenanceTaskService $maintenanceTasks,
    ) {}

    public function overview(User $user): array
    {
        return [
            'duties' => $this->duties($user),
            'seatingPlans' => SeatingPlan::upcoming()
                ->whereHas('facilitators', fn($facilitator) => $facilitator->where('user_id', $user->id))
                ->with('event')
                ->orderBy('starts_at')
                ->get(),
            'practices' => $this->musicPractices->forUser($user)->map(fn($practice) => ['Music', $practice])
                ->concat($this->dancePractices->forUser($user)->map(fn($practice) => ['Dance', $practice]))
                ->sortBy(fn($item) => $item[1]->starts_at)
                ->values(),
            'tasks' => $this->mediaTasks->forUser($user)->map(fn($task) => ['media', $task])
                ->concat($this->maintenanceTasks->forUser($user)->map(fn($task) => ['maintenance', $task])),
        ];
    }

    public function findTask(string $ministry, int $id): Model
    {
        abort_unless(isset(self::TASKS[$ministry]), 404);

        return self::TASKS[$ministry]::findOrFail($id);
    }

    public function updateTask(Model $task, string $status): void
    {
        $task->update(['status' => $status]);
    }

    /**
     * Services from today on where this person facilitates, the nearest first.
     */
    private function duties(User $user): Collection
    {
        return SeatingPlanFacilitator::with('plan.event')
            ->where('user_id', $user->id)
            ->whereHas('plan', fn($plan) => $plan->upcoming())
            ->get()
            ->sortBy([['plan.starts_at', 'asc'], ['time_from', 'asc']])
            ->values();
    }
}
