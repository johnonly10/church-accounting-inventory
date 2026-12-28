<?php

namespace App\Http\Services\Shared\Ministry;

use App\Models\Maintenance\MaintenanceTask;
use App\Models\Music\MusicEvent;
use App\Models\Posterity\PosterityEvent;
use App\Models\Ushering\SeatingPlan;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Makes the Sunday service and the Saturday event of the coming weeks. The times are in config/church.php.
 *
 * Music, dance and media share one record of the Sunday service. Ushering gets a seating plan for it,
 * and maintenance a task to prepare the building.
 */
class WeeklyEventService
{
    private const AREAS = [
        'sunday' => ['music', 'ushering', 'maintenance'],
        'saturday' => ['posterity'],
    ];

    /**
     * Make what is missing. Safe to call often: every week is made once.
     */
    public function create(): int
    {
        $made = 0;

        foreach ($this->missing() as [$area, $date, $day]) {
            $made += DB::transaction(function () use ($area, $date, $day) {
                // Two pages can be opened at the same time. Only one of them gets to add this week.
                if (!DB::table('weekly_events')->insertOrIgnore(['area' => $area, 'date' => $date, 'created_at' => now()])) {
                    return 0;
                }

                $settings = config("church.weekly.{$day}");

                return (int) $this->{$area}(
                    Carbon::parse("{$date} {$settings['from']}"),
                    Carbon::parse("{$date} {$settings['to']}"),
                    $settings,
                );
            });
        }

        return $made;
    }

    /**
     * @return array<int, array{string, string, string}>  ministry, date and day of the week
     */
    private function missing(): array
    {
        $done = DB::table('weekly_events')->where('date', '>=', today()->toDateString())->get()
            ->map(fn($row) => "{$row->area} {$row->date}")
            ->flip();
        $missing = [];

        foreach (self::AREAS as $day => $areas) {
            $first = Carbon::parse($day . ' ' . config("church.weekly.{$day}.from"));

            // Today's is already going on or over.
            if ($first->isPast()) {
                $first->addWeek();
            }

            for ($week = 0; $week < config('church.weekly.weeks'); $week++) {
                $date = $first->copy()->addWeeks($week)->toDateString();

                foreach ($areas as $area) {
                    if (!isset($done["{$area} {$date}"])) {
                        $missing[] = [$area, $date, $day];
                    }
                }
            }
        }

        return $missing;
    }

    /**
     * When the ministry already planned something at this time, that is the service.
     */
    private function music(CarbonInterface $start, CarbonInterface $end, array $settings): bool
    {
        if (MusicEvent::where('starts_at', '<', $end)->where('ends_at', '>', $start)->exists()) {
            return false;
        }

        return (bool) MusicEvent::create([
            'name' => $settings['name'], 'starts_at' => $start, 'ends_at' => $end, 'location' => $settings['location'],
        ]);
    }

    /**
     * The chairs are the same as on the newest plan. The facilitators are chosen every week.
     */
    private function ushering(CarbonInterface $start, CarbonInterface $end, array $settings): bool
    {
        if (SeatingPlan::where('starts_at', '<', $end)->whereRaw('COALESCE(ends_at, starts_at) >= ?', [$start])->exists()) {
            return false;
        }

        $newest = SeatingPlan::has('rows')->with('rows')->latest('id')->first();

        // Without events, so whoever opened the page is not saved as the person who made it.
        $plan = SeatingPlan::withoutEvents(fn() => SeatingPlan::create([
            'name' => $settings['name'], 'starts_at' => $start, 'ends_at' => $end, 'setup' => $newest->setup ?? 'regular',
        ]));

        $plan->rows()->createMany($newest
            ? $newest->rows->map(fn($row) => $row->only($row->getFillable()))->all()
            : [['section' => 'main', 'row_count' => 5, 'left_seats' => 4, 'left_gap' => 2, 'right_seats' => 4]]);

        return true;
    }

    private function maintenance(CarbonInterface $start, CarbonInterface $end, array $settings): bool
    {
        return (bool) MaintenanceTask::create([
            'title' => "Prepare for {$settings['name']}",
            'location' => $settings['location'],
            'description' => "The service is on {$start->format('l, F j, Y')} from {$start->format('g:i A')} to {$end->format('g:i A')}.",
            'due_at' => $start,
        ]);
    }

    private function posterity(CarbonInterface $start, CarbonInterface $end, array $settings): bool
    {
        if (PosterityEvent::where('starts_at', '<', $end)->where('ends_at', '>', $start)->exists()) {
            return false;
        }

        return (bool) PosterityEvent::create([
            'name' => $settings['name'], 'starts_at' => $start, 'ends_at' => $end, 'location' => $settings['location'],
            'is_open' => $settings['registration_open'],
        ]);
    }
}
