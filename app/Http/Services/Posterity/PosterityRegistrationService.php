<?php

namespace App\Http\Services\Posterity;

use App\Http\Services\Notifications\SiteNotifier;
use App\Http\Services\Shared\NotificationSender;
use App\Models\Posterity\PosterityEvent;
use App\Models\Posterity\PosterityParticipant;
use App\Models\Posterity\PosterityRegistration;
use App\Models\User;
use App\Notifications\Posterity\PosterityRegistrationNotification;
use App\Support\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PosterityRegistrationService
{
    public function __construct(
        private PosterityParticipantService $participants,
        private NotificationSender $sender,
        private SiteNotifier $notifier,
    ) {}

    public function getPaginatedRegistrations(Request $request)
    {
        return PosterityRegistration::with(['event', 'participant.guardian', 'consent', 'attendance'])
            ->when($request->filled('search'), fn($query) => $query->where(fn($q) => $q
                ->whereHas('participant', fn($child) => $child->where('name', 'like', "%{$request->search}%"))
                ->orWhereHas('event', fn($event) => $event->where('name', 'like', "%{$request->search}%"))))
            ->when($request->filled('status'), fn($query) => $query->where('status', $request->input('status')))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();
    }

    public function countWithoutConsent(): int
    {
        return PosterityRegistration::active()->doesntHave('consent')->whereHas('event', fn($event) => $event->upcoming())->count();
    }

    // The registrations of this guardian's children that are not over yet, the nearest first
    public function forGuardian(User $guardian): Collection
    {
        return PosterityRegistration::active()
            ->with(['event', 'participant', 'consent', 'attendance'])
            ->whereHas('participant', fn($child) => $child->where('guardian_id', $guardian->id))
            ->whereHas('event', fn($event) => $event->upcoming())
            ->get()
            ->sortBy('event.starts_at')
            ->values();
    }

    // Returns the registration, or why the child cannot be registered
    public function register(PosterityEvent $event, User $guardian, array $data): PosterityRegistration|string
    {
        $result = DB::transaction(function () use ($event, $guardian, $data) {
            // Registrations for one event wait for each other, so the last place is given only once
            $event = PosterityEvent::lockForUpdate()->findOrFail($event->id);

            if ($reason = $event->closedReason()) {
                return $reason;
            }

            $child = isset($data['participant_id'])
                ? PosterityParticipant::where('guardian_id', $guardian->id)->findOrFail($data['participant_id'])
                : new PosterityParticipant($data);

            if (!$event->accepts($child->birthdate)) {
                return "This event is for another age group: {$event->ageLabel()}.";
            }

            if (!$child->exists) {
                $child = $this->participants->create($guardian, $data);
            }

            $registration = $event->registrations()->firstOrNew(['posterity_participant_id' => $child->id]);

            if ($registration->exists && $registration->status === 'registered') {
                return "{$child->name} is already registered.";
            }

            $registration->fill(['status' => 'registered'])->save();

            return $registration;
        });

        if ($result instanceof PosterityRegistration) {
            $this->sender->send([$guardian], new PosterityRegistrationNotification($result));
            $this->tellAdmins($event, 'New registration');
        }

        return $result;
    }

    // The consent goes with it, so a new registration needs a new one
    public function cancel(PosterityRegistration $registration): ?string
    {
        if ($registration->attendance()->exists() || $registration->event->starts_at->isPast()) {
            return 'This event has already started, so the registration cannot be cancelled.';
        }

        DB::transaction(function () use ($registration) {
            $registration->consent()->delete();
            $registration->update(['status' => 'cancelled']);
        });
        $this->tellAdmins($registration->event, 'Registration cancelled');

        return null;
    }

    // Without names, because they are children
    private function tellAdmins(PosterityEvent $event, string $title): void
    {
        $count = $event->registrations()->active()->count();

        $this->notifier->tellRole('POSTERITY', new Notice('event', "{$title}: {$event->name}", 'Children registered now: ' . $count . '.', route('posterity.events.show', $event, false), "posterity.{$event->id}.registrations"));
    }
}
