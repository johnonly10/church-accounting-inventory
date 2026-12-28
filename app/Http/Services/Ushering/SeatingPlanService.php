<?php

namespace App\Http\Services\Ushering;

use App\Http\Services\Concerns\ManagesRecords;
use App\Models\Leader\Event;
use App\Models\User;
use App\Models\Ushering\SeatingPlan;
use App\Models\Ushering\SeatingPlanRow;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SeatingPlanService
{
    use ManagesRecords;

    protected function model(): string
    {
        return SeatingPlan::class;
    }

    private function applyFilters($query, Request $request)
    {
        return $query
            ->with(['rows', 'event'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = "%{$request->search}%";

                $query->where(fn($q) => $q
                    ->where('name', 'like', $search)
                    ->orWhereHas('event', fn($event) => $event->where('name', 'like', $search)));
            })
            ->when($request->filled('setup'), fn($q) => $q->where('setup', $request->input('setup')));
    }

    public function getPaginatedPlans(Request $request)
    {
        return $this->applyFilters(SeatingPlan::query(), $request)->orderByDesc('starts_at')->latest('id')->paginate(10)->withQueryString();
    }

    public function getArchivedPlans(Request $request)
    {
        return $this->applyFilters(SeatingPlan::onlyTrashed(), $request)->orderBy('deleted_at', 'desc')->paginate(10)->withQueryString();
    }

    public function upcoming(int $limit = 5): Collection
    {
        return SeatingPlan::upcoming()->with('rows')->withCount(['facilitators', 'seats'])->orderBy('starts_at')->limit($limit)->get();
    }

    public function countUpcoming(): int
    {
        return SeatingPlan::upcoming()->count();
    }

    public function countWithoutFacilitators(): int
    {
        return SeatingPlan::upcoming()->doesntHave('facilitators')->count();
    }

    /**
     * Events to choose from, the latest first. The event a plan already has is always there, even when archived.
     */
    public function events(?SeatingPlan $plan = null): Collection
    {
        return Event::withTrashed()
            ->where(fn($query) => $query->whereNull('deleted_at')->orWhere('id', $plan?->event_id))
            ->orderByDesc('start_at')
            ->get();
    }

    /**
     * People who can facilitate. Someone who already does stays in the list after leaving the ministry.
     */
    public function people(?SeatingPlan $plan = null): Collection
    {
        return User::ushers()
            ->orWhereIn('id', $plan?->facilitators()->pluck('user_id') ?? [])
            ->orderBy('name')
            ->pluck('name', 'id');
    }

    /**
     * The lines the form starts with: what was typed, else what is saved, else an example of each setup.
     */
    public function formSections(?SeatingPlan $plan = null): array
    {
        $line = fn(int $rows, int $side) => [
            'row_count' => $rows, 'left_seats' => $side, 'left_gap' => 2, 'middle_seats' => 0, 'right_gap' => 0, 'right_seats' => $side,
        ];

        $sections = [
            'main' => [$line(5, 4)],
            'top' => [$line(2, 4)],
            'right' => [$line(3, 3)],
            'bottom' => [$line(2, 4)],
        ];

        $setup = old('setup', $plan?->setup);
        $filled = old('setup') ? old('sections', []) : $plan?->layout();

        if (is_string($setup) && is_array($filled)) {
            foreach (array_keys(SeatingPlan::getSections($setup)) as $section) {
                $sections[$section] = array_values((array) ($filled[$section] ?? []));
            }
        }

        return $sections;
    }

    public function create(array $data): Model
    {
        return DB::transaction(function () use ($data) {
            $plan = SeatingPlan::create($data);
            $this->saveRows($plan, $data['sections']);
            $plan->facilitators()->createMany($data['facilitators'] ?? []);

            return $plan;
        });
    }

    public function update(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data) {
            $before = [$record->setup, $record->layout()];

            // Touch also remembers who changed the plan when only its seats are different.
            $record->fill($data)->touch();
            $record->rows()->delete();
            $this->saveRows($record, $data['sections']);

            // Other chairs than before, so the marks would be on the wrong ones.
            if ($before !== [$record->setup, $record->load('rows')->layout()]) {
                $record->seats()->delete();
            }

            $record->facilitators()->delete();
            $record->facilitators()->createMany($data['facilitators'] ?? []);

            return $record;
        });
    }

    private function saveRows(SeatingPlan $plan, array $sections): void
    {
        foreach (array_keys(SeatingPlan::getSections($plan->setup)) as $section) {
            foreach ($sections[$section] ?? [] as $line) {
                $numbers = array_map(fn($name) => (int) ($line[$name] ?? 0), array_combine(SeatingPlanRow::NUMBERS, SeatingPlanRow::NUMBERS));

                $plan->rows()->create(['section' => $section] + $numbers);
            }
        }
    }
}
