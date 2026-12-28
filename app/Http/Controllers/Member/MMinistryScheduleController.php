<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\Ministry\UpdateTaskRequest;
use App\Http\Services\Member\MinistryScheduleService;
use Illuminate\Support\Facades\Gate;

/**
 * Members report on their tasks.
 */
class MMinistryScheduleController extends Controller
{
    public function __construct(private MinistryScheduleService $scheduleService) {}

    public function task(UpdateTaskRequest $request, string $ministry, int $id)
    {
        $task = $this->scheduleService->findTask($ministry, $id);
        Gate::authorize('respond', $task);
        $this->scheduleService->updateTask($task, $request->validated('status'));

        return $this->back('success', 'The task was updated.');
    }

    private function back(string $type, string $message)
    {
        return redirect()->route('member.profiles.index', ['tab' => 'ministry'])->with($type, $message);
    }
}
