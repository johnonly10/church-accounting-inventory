<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Http\Services\Guest\EventService;
use App\Models\Leader\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function __construct(private EventService $eventService) {}

    public function index()
    {
        return view('guest.events.index', $this->eventService->all());
    }

    public function show(Request $request, Event $event)
    {
        return view('guest.events.show', $this->eventService->details($event, $request->user()));
    }

    /**
     * Only reached when signed in: visitors sign in first, then come back to the event.
     */
    public function signIn(Event $event)
    {
        return redirect()->route('events.show', $event->slug);
    }

    public function join(Request $request, Event $event)
    {
        $error = $this->eventService->join($event, $request->user());

        return $this->back($event, $error, 'You joined this event. See you there!');
    }

    public function leave(Request $request, Event $event)
    {
        $error = $this->eventService->leave($event, $request->user());

        return $this->back($event, $error, 'You are no longer joining this event.');
    }

    private function back(Event $event, ?string $error, string $success)
    {
        return redirect()->route('events.show', $event->slug)
            ->with($error ? 'error' : 'success', $error ?? $success);
    }
}
