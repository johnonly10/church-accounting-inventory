<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Http\Services\Maintenance\MaintenanceApplicationService;
use App\Http\Services\Maintenance\MaintenanceMemberService;
use App\Http\Services\Maintenance\MaintenanceTaskService;

class MaintenanceDashboardController extends Controller
{
    public function __invoke(
        MaintenanceMemberService $members,
        MaintenanceTaskService $tasks,
        MaintenanceApplicationService $applications,
    ) {
        return view('ministry.dashboard', [
            'area' => 'maintenance',
            'actions' => ['Add Task' => route('maintenance.tasks.create')],
            'stats' => [
                'Members' => $members->count(),
                'Unfinished tasks' => $tasks->countUnfinished(),
                'Urgent tasks' => $tasks->countUrgent(),
                'New applications' => $applications->countActive(),
            ],
            'bars' => ['title' => 'All tasks', 'subTitle' => 'By status', 'rows' => $tasks->statusBars()],
            'todo' => [
                [$tasks->countLate(), 'task is late', 'tasks are late', route('maintenance.tasks.index')],
                [$tasks->countWithoutPeople(), 'task has nobody', 'tasks have nobody', route('maintenance.tasks.index')],
                $applications->todo(),
            ],
            'tasks' => $tasks->urgent(),
            'taskUrl' => fn($task) => route('maintenance.tasks.show', $task),
        ]);
    }
}
