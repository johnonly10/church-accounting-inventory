<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leader\Events\StoreEventsRequest;
use App\Http\Requests\Leader\Events\UpdateEventsRequest;
use App\Http\Services\Leader\EventService;
use App\Models\Leader\Event;
use Illuminate\Http\Request;

class LEventController extends Controller
{
    public function __construct(private EventService $eventService) {}

    public function index(Request $request)
    {
        $events = $this->eventService->getPaginatedEvents($request);

        return view('leader.events.index', compact('events'));
    }

    public function create()
    {
        return view('leader.events.create');
    }

    public function store(StoreEventsRequest $request)
    {
        $this->eventService->create($request->validated());

        return redirect()->route('leader.events.index')->with('success', 'Event Successfully Created');
    }

    public function edit(Event $event)
    {
        return view('leader.events.edit', compact('event'));
    }

    public function update(UpdateEventsRequest $request, Event $event)
    {
        $this->eventService->update($event, $request->validated());

        return redirect()->route('leader.events.index')->with('success', 'Event Successfully Updated');
    }

    public function archived(Request $request)
    {
        $events = $this->eventService->getArchivedEvents($request);

        return view('leader.events.archive', compact('events'));
    }

    public function archive(Event $event)
    {
        $this->eventService->archive($event);

        return redirect()->route('leader.events.index')->with('success', 'Event Successfully Archived');
    }

    public function restore($id)
    {
        $this->eventService->restore($id);

        return redirect()->route('leader.events.archived')->with('success', 'Event Successfully Restored');
    }

    public function forceDelete($id)
    {
        $this->eventService->forceDelete($id);

        return redirect()->route('leader.events.archived')->with('success', 'Event Successfully Deleted');
    }
}
