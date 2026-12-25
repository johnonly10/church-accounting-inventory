<?php

namespace Database\Seeders;

use App\Models\Ushering\SeatingPlan;
use Database\Seeders\Concerns\SeedsMinistry;
use Illuminate\Database\Seeder;

/**
 * Sample data for the ushering ministry: the admin, five members, and a seating plan with facilitators.
 */
class UsheringSeeder extends Seeder
{
    use SeedsMinistry;

    public function run(): void
    {
        $ushers = $this->applicants('USHERING', $this->admin('USHERING'), 'We need ushers for the Sunday service.');
        $sunday = now()->addWeek()->next('Sunday');

        $plan = SeatingPlan::firstOrCreate(['name' => 'Sunday Service Seating'], [
            'setup' => 'regular',
            'starts_at' => $sunday->copy()->setTime(9, 0),
            'ends_at' => $sunday->copy()->setTime(11, 0),
        ]);

        if (!$plan->wasRecentlyCreated) {
            return;
        }

        // Four chairs, a gap of two, four chairs.
        $plan->rows()->create([
            'section' => 'main', 'row_count' => 8,
            'left_seats' => 4, 'left_gap' => 2, 'middle_seats' => 0, 'right_gap' => 0, 'right_seats' => 4,
        ]);

        foreach ([['Main door', '08:30', '09:30'], ['Seating', '08:30', '11:00'], ['Offering', '10:00', '11:00']] as $i => [$duty, $from, $to]) {
            $plan->facilitators()->create(['user_id' => $ushers[$i]->id, 'duty' => $duty, 'time_from' => $from, 'time_to' => $to]);
        }
    }
}
