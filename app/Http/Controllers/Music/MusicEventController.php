<?php

namespace App\Http\Controllers\Music;

use App\Http\Controllers\Controller;
use App\Http\Requests\Music\MusicAvailabilityRequest;
use App\Http\Requests\Music\StoreMusicEventRequest;
use App\Http\Requests\Music\UpdateMusicEventRequest;
use App\Http\Services\Music\MusicAvailabilityService;
use App\Http\Services\Music\MusicEventService;
use App\Http\Services\Music\MusicLineupService;
use App\Http\Services\Music\MusicMemberService;
use App\Models\Music\MusicAssignment;
use App\Models\Music\MusicEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MusicEventController extends Controller
{
    public function __construct(
        private MusicEventService $eventService,
        private MusicLineupService $lineupService,
        private MusicMemberService $memberService,
        private MusicAvailabilityService $availability,
    ) {}

    public function index(Request $request)
    {
        return view('music.events.index', ['events' => $this->eventService->getPaginatedEvents($request)]);
    }

    public function create()
    {
        return $this->form(null);
    }

    /**
     * The people who are not free at a time, for the form of an event.
     */
    public function availability(MusicAvailabilityRequest $request)
    {
        $event = MusicEvent::find($request->validated('event'));

        return response()->json(['busy' => (object) $this->availability->busy(
            $request->date('starts_at'),
            $request->date('ends_at'),
            $this->memberService->options()->keys()->merge($event?->assignments()->pluck('user_id') ?? [])->unique(),
            $event,
        )]);
    }

    public function store(StoreMusicEventRequest $request)
    {
        $event = $this->eventService->create($request->validated());

        return redirect()->route('music.events.show', $event)->with('success', 'Music Event Successfully Posted');
    }

    /**
     * The lineup and the people of an event.
     */
    public function show(MusicEvent $event)
    {
        Gate::authorize('manage', $event);

        $people = $this->memberService->musicians();
        $busy = collect($people)->map(fn($name, $id) => $this->availability->conflict($id, $event))->filter();

        return view('music.events.show', [
            'event' => $event->load(['event', 'lineup.song', 'lineup.danceAssignments', 'assignments.user', 'danceAssignments.user', 'practices' => fn($query) => $query->orderBy('starts_at')]),
            'songs' => $this->lineupService->songs(),
            'people' => $people->diffKeys($busy),
            'busy' => $busy->map(fn($reason, $id) => "{$people[$id]}: {$reason}"),
            'parts' => MusicAssignment::parts(),
        ]);
    }

    public function edit(MusicEvent $event)
    {
        Gate::authorize('manage', $event);

        return $this->form($event->load(['lineup.song', 'practices' => fn($query) => $query->orderBy('starts_at')]));
    }

    public function update(UpdateMusicEventRequest $request, MusicEvent $event)
    {
        $this->eventService->update($event, $request->validated());

        return redirect()->route('music.events.show', $event)->with('success', 'Music Event Successfully Updated');
    }

    private function form(?MusicEvent $event)
    {
        $team = $event?->team() ?? [];

        return view('music.events.form', [
            'event' => $event,
            'churchEvents' => $this->eventService->churchEvents($event),
            'team' => $team,
            'others' => $event?->others() ?? collect(),
            // Someone who left the ministry stays in the list while they are in the team.
            'people' => $this->memberService->musicians()->union(collect($team)->mapWithKeys(fn($item) => [$item->user_id => $item->user->name])),
            'songs' => $this->lineupService->songs(),
        ]);
    }

    public function destroy(MusicEvent $event)
    {
        Gate::authorize('manage', $event);
        $this->eventService->delete($event);

        return redirect()->route('music.events.index')->with('success', 'Music Event Successfully Deleted');
    }
}
