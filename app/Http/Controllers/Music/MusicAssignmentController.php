<?php

namespace App\Http\Controllers\Music;

use App\Http\Controllers\Controller;
use App\Http\Requests\Music\StoreMusicAssignmentRequest;
use App\Http\Services\Music\MusicAssignmentService;
use App\Models\Music\MusicAssignment;
use App\Models\Music\MusicEvent;
use Illuminate\Support\Facades\Gate;

class MusicAssignmentController extends Controller
{
    public function __construct(private MusicAssignmentService $assignmentService) {}

    public function store(StoreMusicAssignmentRequest $request, MusicEvent $event)
    {
        $problem = $this->assignmentService->assign($event, $request->validated());

        return redirect()->route('music.events.show', $event)
            ->with($problem ? 'error' : 'success', $problem ?? 'Person Successfully Assigned');
    }

    public function destroy(MusicAssignment $assignment)
    {
        Gate::authorize('manage', $assignment);
        $this->assignmentService->remove($assignment);

        return redirect()->route('music.events.show', $assignment->music_event_id)->with('success', 'Person Successfully Removed');
    }
}
