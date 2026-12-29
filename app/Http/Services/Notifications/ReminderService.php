<?php

namespace App\Http\Services\Notifications;

use App\Models\Leader\Event;
use App\Models\Posterity\PosterityEvent;
use App\Support\Notice;
use Illuminate\Support\Facades\Cache;

// The hosting has Swoole, whose own defer() would be used without this line
use function Illuminate\Support\defer;

// Reminds people of the events they joined, once, a day before
class ReminderService
{
    public function __construct(private SiteNotifier $notifier) {}

    public function send(): int
    {
        $sent = 0;
        $soon = [now(), now()->addDay()];

        foreach (Event::whereBetween('start_at', $soon)->with('members')->get() as $event) {
            $sent += $this->remind("event.{$event->id}", $event->start_at, $event->members, new Notice(
                'event', "Coming soon: {$event->name}", "{$event->schedule()}, {$event->location}. We look forward to seeing you!",
                route('events.show', $event->slug, false), "event.{$event->id}.reminder",
            ));
        }

        foreach (PosterityEvent::whereBetween('starts_at', $soon)->with(['registrations' => fn($query) => $query->active()->with('participant.guardian')])->get() as $event) {
            $sent += $this->remind("posterity.{$event->id}", $event->starts_at, $event->registrations->pluck('participant.guardian')->filter(), new Notice(
                'event', "Coming soon: {$event->name}", "{$event->schedule()}, {$event->location}. We look forward to seeing your family!",
                route('member.posterity.index', absolute: false), "posterity.{$event->id}.reminder",
            ));
        }

        return $sent;
    }

    // Also works on servers without a scheduler: an open page asks for it now and then
    public function sendSometimes(): void
    {
        if (Cache::add('reminders-checked', true, now()->addMinutes(15))) {
            defer(fn() => rescue(fn() => $this->send()));
        }
    }

    private function remind(string $name, $start, $people, Notice $notice): int
    {
        // A changed time gets a new reminder
        if ($people->isEmpty() || !Cache::add("reminded|{$name}|{$start->timestamp}", true, $start->copy()->addDay())) {
            return 0;
        }

        $this->notifier->tellNow($people, $notice);

        return $people->count();
    }
}
