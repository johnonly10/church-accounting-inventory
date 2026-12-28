<?php

namespace App\Http\Services\Posterity;

use App\Http\Services\Security\AuditLogger;
use App\Models\Posterity\PosterityAttendance;
use App\Models\Posterity\PosterityEvent;
use App\Models\Posterity\PosterityRegistration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PosterityAttendanceService
{
    public function __construct(private PosterityNotificationService $notifications, private AuditLogger $audit) {}

    /**
     * Events of today and before, with how many children were there.
     */
    public function getPaginatedEvents(Request $request)
    {
        $marked = fn($status) => fn($query) => $query->active()->whereHas('attendance', fn($mark) => $mark->where('status', $status));

        return PosterityEvent::where('starts_at', '<', today()->addDay())
            ->withCount([
                'registrations' => fn($query) => $query->active(),
                'registrations as present_count' => $marked('present'),
                'registrations as absent_count' => $marked('absent'),
            ])
            ->when($request->filled('search'), fn($query) => $query->where(fn($q) => $q
                ->where('name', 'like', "%{$request->search}%")
                ->orWhere('location', 'like', "%{$request->search}%")))
            ->orderByDesc('starts_at')
            ->paginate(10)
            ->withQueryString();
    }

    public function registrations(PosterityEvent $event): Collection
    {
        // This list shows health notes and emergency contacts.
        $this->audit->logOnce(auth()->id() . "|{$event->id}", 'viewed', $event);

        return $event->registrations()
            ->active()
            ->with(['participant.guardian', 'consent', 'attendance' => ['notifications', 'marker']])
            ->get()
            ->sortBy('participant.name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * Mark the children who are not marked yet. Each guardian gets one email.
     * Returns why nothing was saved, or null when it worked.
     *
     * @param  array<int, ?string>  $marks  status by registration
     */
    public function mark(PosterityEvent $event, array $marks, User $admin): ?string
    {
        if (!$event->takesAttendance()) {
            return 'Attendance opens on the day of the event.';
        }

        $marks = array_filter($marks);

        $result = DB::transaction(function () use ($event, $marks, $admin) {
            // The lock stops two people who save at the same moment from sending every email twice.
            $registrations = $event->registrations()->active()->whereKey(array_keys($marks))
                ->lockForUpdate()->with(['participant', 'consent', 'event'])->get();
            $registrations->load('attendance');
            $new = $registrations->whereNull('attendance');

            foreach ($new as $registration) {
                if ($problem = $this->problem($registration, $marks[$registration->id])) {
                    return $problem;
                }
            }

            return $new->map(fn($registration) => $registration->attendance()->create([
                'status' => $marks[$registration->id],
                'marked_by' => $admin->id,
            ]))->values();
        });

        if (is_string($result)) {
            return $result;
        }

        $result->each(fn($attendance) => $this->notifications->tell($attendance));

        return null;
    }

    /**
     * Correct a child who was marked wrong. The guardian gets a new email.
     */
    public function correct(PosterityAttendance $attendance, string $status, User $admin): ?string
    {
        if ($problem = $this->problem($attendance->registration, $status)) {
            return $problem;
        }

        $attendance->update(['status' => $status, 'marked_by' => $admin->id]);

        if ($attendance->wasChanged('status')) {
            $this->notifications->tell($attendance);
        }

        return null;
    }

    /**
     * Before the event starts a child can still arrive, so no parent hears "not in the event" too early.
     */
    private function problem(PosterityRegistration $registration, string $status): ?string
    {
        $child = $registration->participant->name;

        return match (true) {
            $status === 'present' && !$registration->consent => "{$child} has no consent yet. The guardian must give permission in their account first.",
            $status === 'absent' && $registration->event->starts_at->isFuture() => "The event has not started yet, so {$child} can still arrive.",
            default => null,
        };
    }
}
