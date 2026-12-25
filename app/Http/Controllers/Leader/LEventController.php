<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Events\StoreEventsRequest;
use App\Http\Requests\Events\UpdateEventsRequest;
use App\Models\Event;
use App\Services\EventService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LEventController extends Controller
{

    protected EventService $eventService;
    public function __construct(EventService $eventService)
    {
        $this->eventService = $eventService;
    }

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
        $validated = $request->validated();

        $validated['image_path'] = $this->eventService->upload($request->file('image_path'));


        $validated['slug'] = Str::slug($request->name);
        Event::create($validated);

        return redirect()->route('leader.events.index')->with('success', 'Event Successfully Created');
    }

    public function edit(Event $event)
    {
        return view('leader.events.edit', compact('event'));
    }

    public function update(UpdateEventsRequest $request, Event $event)
    {
        $validated = $request->safe()->except(['image_path', 'remove_image']);
        $oldImage = null;

        if ($request->hasFile('image_path')) {
            $oldImage = $event->image_path;
            $validated['image_path'] = $this->eventService->upload($request->file('image_path'));
        }

        $validated['slug'] = Str::slug($validated['name']);

        $event->update($validated);
        $this->eventService->delete($oldImage);

        return redirect()->route('leader.events.index')->with('success', 'Event Successfully Updated');
    }

    public function archived(Request $request)
    {
        $events = $this->eventService->getArchivedEvents($request);
        return view('leader.events.archive', compact('events'));
    }

    public function archive(Event $event)
    {
        $event->delete();
        return redirect()->route('leader.events.index')->with('success', 'Event Successfully Archived');
    }

    public function restore($id)
    {
        Event::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->route('leader.events.archived')->with('success', 'Event Successfully Restored');
    }

    public function forceDelete($id)
    {
        $event = Event::onlyTrashed()->findOrFail($id);
        $event->forceDelete();
        $this->eventService->delete($event->image_path);

        return redirect()->route('leader.events.archived')->with('success', 'Event Successfully Deleted');
    }
}
