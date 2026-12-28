<?php

namespace App\Http\Controllers\Media;

use App\Http\Controllers\Controller;
use App\Http\Requests\Media\StoreMediaTaskRequest;
use App\Http\Services\Media\MediaAssignmentService;
use App\Http\Services\Media\MediaMemberService;
use App\Http\Services\Media\MediaTaskService;
use App\Models\Media\MediaTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MediaTaskController extends Controller
{
    public function __construct(
        private MediaTaskService $taskService,
        private MediaAssignmentService $assignmentService,
        private MediaMemberService $memberService,
    ) {}

    public function index(Request $request)
    {
        return view('media.tasks.index', ['tasks' => $this->taskService->getPaginatedTasks($request)]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function store(StoreMediaTaskRequest $request)
    {
        $this->taskService->create($request->validated());

        return $this->saved('Task Successfully Created');
    }

    public function edit(MediaTask $task)
    {
        Gate::authorize('manage', $task);

        return $this->form($task);
    }

    public function update(StoreMediaTaskRequest $request, MediaTask $task)
    {
        $this->taskService->update($task, $request->validated());

        return $this->saved('Task Successfully Updated');
    }

    public function destroy(MediaTask $task)
    {
        Gate::authorize('manage', $task);
        $this->taskService->delete($task);

        return $this->saved('Task Successfully Deleted');
    }

    private function form(?MediaTask $task)
    {
        return view('media.tasks.form', [
            'task' => $task,
            'events' => $this->assignmentService->eventOptions($task?->event_id),
            'people' => $this->memberService->options($task?->user),
        ]);
    }

    private function saved(string $message)
    {
        return redirect()->route('media.tasks.index')->with('success', $message);
    }
}
