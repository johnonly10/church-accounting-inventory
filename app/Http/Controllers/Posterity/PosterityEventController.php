<?php

namespace App\Http\Controllers\Posterity;

use App\Http\Controllers\Controller;
use App\Http\Requests\Posterity\StorePosterityEventRequest;
use App\Http\Requests\Posterity\UpdatePosterityEventRequest;
use App\Http\Services\Posterity\PosterityAttendanceService;
use App\Http\Services\Posterity\PosterityEventService;
use App\Models\Posterity\PosterityEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PosterityEventController extends Controller
{
    public function __construct(private PosterityEventService $eventService) {}

    public function index(Request $request)
    {
        return view('posterity.events.index', ['events' => $this->eventService->getPaginatedEvents($request)]);
    }

    public function create()
    {
        return view('posterity.events.form', ['event' => null]);
    }

    public function store(StorePosterityEventRequest $request)
    {
        return $this->saved($this->eventService->create($request->validated()), 'Event Successfully Created');
    }

    /**
     * The registered children and their attendance.
     */
    public function show(PosterityEvent $event, PosterityAttendanceService $attendance)
    {
        Gate::authorize('manage', $event);

        return view('posterity.events.show', ['event' => $event, 'registrations' => $attendance->registrations($event)]);
    }

    public function edit(PosterityEvent $event)
    {
        Gate::authorize('manage', $event);

        return view('posterity.events.form', ['event' => $event]);
    }

    public function update(UpdatePosterityEventRequest $request, PosterityEvent $event)
    {
        $this->eventService->update($event, $request->validated());

        return $this->saved($event, 'Event Successfully Updated');
    }

    public function destroy(PosterityEvent $event)
    {
        Gate::authorize('manage', $event);
        $problem = $this->eventService->delete($event);

        return redirect()->route('posterity.events.index')->with($problem ? 'error' : 'success', $problem ?? 'Event Successfully Deleted');
    }

    private function saved(PosterityEvent $event, string $message)
    {
        return redirect()->route('posterity.events.show', $event)->with('success', $message);
    }
}
