<?php

namespace App\Http\Controllers\Dance;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dance\StoreDanceAssignmentRequest;
use App\Http\Requests\Dance\UpdateDanceAssignmentRequest;
use App\Http\Services\Dance\DanceAssignmentService;
use App\Http\Services\Dance\DanceMemberService;
use App\Http\Services\Music\MusicEventService;
use App\Models\Dance\DanceAssignment;
use App\Models\Music\MusicEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Dancers for the events of the music ministry. Events and songs are only read here.
 */
class DanceAssignmentController extends Controller
{
    public function __construct(private DanceAssignmentService $assignmentService) {}

    public function index(Request $request, MusicEventService $events)
    {
        return view('dance.assignments.index', ['events' => $events->getPaginatedEvents($request)]);
    }

    public function show(MusicEvent $event, DanceMemberService $members)
    {
        Gate::authorize('manage', DanceAssignment::class);

        $people = $members->options();

        return view('dance.assignments.show', [
            'event' => $event->load(['lineup.song.choreographies', 'danceAssignments' => ['user', 'lineup.song', 'choreography']]),
            'people' => $people,
            'busy' => $this->assignmentService->busy($event, $people->keys()),
        ]);
    }

    public function store(StoreDanceAssignmentRequest $request, MusicEvent $event)
    {
        [$count, $problems] = $this->assignmentService->assign($event, $request->validated());

        if ($count === 0) {
            return back()->withInput()->with('error', implode(' ', $problems));
        }

        return $this->back($event->id, null, implode(' ', [$count . ' ' . str('Dancer')->plural($count) . ' Successfully Assigned.', ...$problems]));
    }

    public function edit(DanceAssignment $assignment)
    {
        Gate::authorize('manage', $assignment);

        return view('dance.assignments.edit', [
            'assignment' => $assignment->load(['user', 'musicEvent.lineup.song.choreographies', 'choreography']),
        ]);
    }

    public function update(UpdateDanceAssignmentRequest $request, DanceAssignment $assignment)
    {
        return $this->back($assignment->music_event_id, $this->assignmentService->update($assignment, $request->validated()), 'Assignment Successfully Updated');
    }

    public function destroy(DanceAssignment $assignment)
    {
        Gate::authorize('manage', $assignment);
        $this->assignmentService->remove($assignment);

        return $this->back($assignment->music_event_id, null, 'Dancer Successfully Removed');
    }

    private function back(int $event, ?string $problem, string $message)
    {
        return redirect()->route('dance.assignments.show', $event)->with($problem ? 'error' : 'success', $problem ?? $message);
    }
}
