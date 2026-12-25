<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Maintenance\StoreMaintenanceAssignmentRequest;
use App\Http\Requests\Maintenance\StoreMaintenanceTaskRequest;
use App\Http\Requests\Maintenance\UpdateMaintenanceTaskRequest;
use App\Http\Services\Maintenance\MaintenanceAssignmentService;
use App\Http\Services\Maintenance\MaintenanceMemberService;
use App\Http\Services\Maintenance\MaintenanceTaskService;
use App\Models\Maintenance\MaintenanceTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MaintenanceTaskController extends Controller
{
    public function __construct(private MaintenanceTaskService $taskService) {}

    public function index(Request $request)
    {
        return view('maintenance.tasks.index', ['tasks' => $this->taskService->getPaginatedTasks($request)]);
    }

    public function create()
    {
        return view('maintenance.tasks.form', ['task' => null]);
    }

    public function store(StoreMaintenanceTaskRequest $request)
    {
        return $this->saved($this->taskService->create($request->validated()), 'Task Successfully Created');
    }

    public function show(MaintenanceTask $task, MaintenanceMemberService $members)
    {
        Gate::authorize('manage', $task);
        $assigned = $task->assignments()->with('user')->get()->pluck('user.name', 'user_id');

        return view('maintenance.tasks.show', [
            'task' => $task,
            'assigned' => $assigned,
            'people' => $members->options()->union($assigned),
        ]);
    }

    public function edit(MaintenanceTask $task)
    {
        Gate::authorize('manage', $task);

        return view('maintenance.tasks.form', ['task' => $task]);
    }

    public function update(UpdateMaintenanceTaskRequest $request, MaintenanceTask $task)
    {
        $this->taskService->update($task, $request->validated());

        return $this->saved($task, 'Task Successfully Updated');
    }

    public function assign(StoreMaintenanceAssignmentRequest $request, MaintenanceTask $task, MaintenanceAssignmentService $assignments)
    {
        $assignments->assign($task, array_map('intval', $request->validated('people') ?? []));

        return $this->saved($task, 'People Successfully Assigned');
    }

    public function destroy(MaintenanceTask $task)
    {
        Gate::authorize('manage', $task);
        $this->taskService->delete($task);

        return redirect()->route('maintenance.tasks.index')->with('success', 'Task Successfully Deleted');
    }

    private function saved(MaintenanceTask $task, string $message)
    {
        return redirect()->route('maintenance.tasks.show', $task)->with('success', $message);
    }
}
