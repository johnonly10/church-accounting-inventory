<?php

namespace App\Http\Services\Posterity;

use App\Models\Posterity\PosterityConsent;
use App\Models\Posterity\PosterityRegistration;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PosterityConsentService
{
    /**
     * The words a guardian agrees to. They are saved with the consent, so a later change here
     * does not change what somebody signed.
     */
    public function statement(PosterityRegistration $registration): string
    {
        $child = $registration->participant->name;
        $event = $registration->event;

        return "I am the parent or legal guardian of {$child}. "
            . "I give permission for {$child} to join {$event->name} on {$event->schedule()} at {$event->location}. "
            . "If there is an emergency and I cannot be reached, the leaders may get medical help for {$child}.";
    }

    /**
     * Returns why the consent cannot be signed, or null when it is saved.
     */
    public function sign(PosterityRegistration $registration, User $guardian, array $data): ?string
    {
        return DB::transaction(function () use ($registration, $guardian, $data) {
            $registration = PosterityRegistration::lockForUpdate()->findOrFail($registration->id);

            if ($registration->status !== 'registered') {
                return 'This registration was cancelled.';
            }

            if ($registration->consent()->exists()) {
                return 'You already gave your permission.';
            }

            $registration->consent()->create([
                'user_id' => $guardian->id,
                'signed_name' => $data['signed_name'],
                'relationship' => $data['relationship'],
                'statement' => $this->statement($registration),
                'signed_at' => now(),
            ]);

            return null;
        });
    }

    public function load(PosterityConsent $consent): PosterityConsent
    {
        return $consent->load(['registration.event', 'registration.participant.guardian']);
    }
}
