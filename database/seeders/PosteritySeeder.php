<?php

namespace Database\Seeders;

use App\Http\Services\Posterity\PosterityConsentService;
use App\Models\Posterity\PosterityEvent;
use App\Models\Posterity\PosterityParticipant;
use App\Models\Posterity\PosterityRegistration;
use App\Models\User;
use Database\Seeders\Concerns\SeedsMinistry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Sample data for the posterity ministry: the admin, and five parents who applied as helpers and each have a child.
 * The children are registered for a coming event and were at one that is over.
 */
class PosteritySeeder extends Seeder
{
    use SeedsMinistry;

    public function run(): void
    {
        $admin = $this->admin('POSTERITY');
        $this->applicants('POSTERITY', $admin, 'We need helpers who love children.');
        $coming = $this->event("Children's Camp", now()->addWeeks(2)->setTime(9, 0), true);
        $past = $this->event('Bible Story Day', now()->subWeek()->setTime(9, 0), false);

        foreach ($this->members('POSTERITY') as $i => $parent) {
            $child = $this->child($parent, $i);

            // Two parents still need to give permission for the coming event.
            if ($coming->wasRecentlyCreated) {
                $registration = $coming->registrations()->create(['posterity_participant_id' => $child->id]);

                if ($i < 3) {
                    $this->consent($registration, $parent);
                }
            }

            if ($past->wasRecentlyCreated) {
                $registration = $past->registrations()->create(['posterity_participant_id' => $child->id]);
                $this->consent($registration, $parent);
                $registration->attendance()->create(['status' => $i === 4 ? 'absent' : 'present', 'marked_by' => $admin->id]);
            }
        }
    }

    private function child(User $parent, int $i): PosterityParticipant
    {
        $lastName = str($parent->name)->afterLast(' ');

        return PosterityParticipant::where('guardian_id', $parent->id)->first() ?? PosterityParticipant::create([
            'guardian_id' => $parent->id,
            'name' => ['Mia', 'Sam', 'Lucas', 'Chloe', 'Nathan'][$i] . " {$lastName}",
            'birthdate' => now()->subYears(6 + $i)->subMonths(2),
            'medical_notes' => $i === 0 ? 'Peanut allergy' : null,
            'emergency_contact' => $parent->name,
            'emergency_number' => '0917 ' . random_int(100, 999) . ' ' . random_int(1000, 9999),
        ]);
    }

    private function event(string $name, Carbon $start, bool $open): PosterityEvent
    {
        return PosterityEvent::firstOrCreate(['name' => $name], [
            'description' => 'Games, songs and Bible stories.',
            'starts_at' => $start,
            'ends_at' => $start->copy()->addHours(3),
            'location' => 'Main Hall',
            'min_age' => 4,
            'max_age' => 12,
            'capacity' => 30,
            'is_open' => $open,
        ]);
    }

    private function consent(PosterityRegistration $registration, User $parent): void
    {
        $registration->consent()->create([
            'user_id' => $parent->id,
            'signed_name' => $parent->name,
            'relationship' => 'parent',
            'statement' => app(PosterityConsentService::class)->statement($registration),
            'signed_at' => $registration->event->starts_at->copy()->subWeeks(3),
        ]);
    }
}
