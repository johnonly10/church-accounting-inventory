<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leader\Events\StoreEventsRequest;
use App\Http\Requests\Leader\Events\UpdateEventDetailsRequest;
use App\Http\Requests\Leader\Events\UpdateEventsRequest;
use App\Http\Services\Leader\EventService;
use App\Models\Leader\Event;
use Illuminate\Http\Request;

/**
 * Events in the back office. Leaders and staff use the same pages, each inside their own menu.
 */
class LEventController extends Controller
{
    public function __construct(private EventService $eventService) {}

    public function index(Request $request)
    {
        return $this->page('index', ['events' => $this->eventService->getPaginatedEvents($request)]);
    }

    public function create()
    {
        return $this->page('create');
    }

    public function store(StoreEventsRequest $request)
    {
        $this->eventService->create($request->validated());

        return $this->to('index')->with('success', 'Event Successfully Created');
    }

    /**
     * The members who joined the event.
     */
    public function show(Request $request, Event $event)
    {
        return $this->page('show', ['event' => $event, 'members' => $this->eventService->getMembers($event, $request)]);
    }

    public function edit(Event $event)
    {
        return $this->page('edit', ['event' => $event]);
    }

    public function update(UpdateEventsRequest $request, Event $event)
    {
        $this->eventService->update($event, $request->validated());

        return $this->to('index')->with('success', 'Event Successfully Updated');
    }

    /**
     * Choose an event to add details to.
     */
    public function details(Request $request)
    {
        return $this->page('details', ['events' => $this->eventService->getPaginatedEvents($request)]);
    }

    public function editDetails(Event $event)
    {
        return $this->page('edit-details', ['event' => $event]);
    }

    public function updateDetails(UpdateEventDetailsRequest $request, Event $event)
    {
        $this->eventService->updateDetails($event, $request->validated());

        return redirect()->route("{$this->area()}.event-details.index")->with('success', 'Event Details Successfully Saved');
    }

    public function archived(Request $request)
    {
        return $this->page('archive', ['events' => $this->eventService->getArchivedEvents($request)]);
    }

    public function archive(Event $event)
    {
        $this->eventService->archive($event);

        return $this->to('index')->with('success', 'Event Successfully Archived');
    }

    public function restore($id)
    {
        $this->eventService->restore($id);

        return $this->to('archived')->with('success', 'Event Successfully Restored');
    }

    public function forceDelete($id)
    {
        if (!$this->eventService->forceDelete($id)) {
            return $this->to('archived')->with('error', 'Members joined this event, so it stays in the archive to keep their history.');
        }

        return $this->to('archived')->with('success', 'Event Successfully Deleted');
    }

    private function area(): string
    {
        return request()->routeIs('staff.*') ? 'staff' : 'leader';
    }

    private function page(string $view, array $data = [])
    {
        return view("leader.events.{$view}", $data + ['area' => $this->area()]);
    }

    private function to(string $page)
    {
        return redirect()->route("{$this->area()}.events.{$page}");
    }
}
