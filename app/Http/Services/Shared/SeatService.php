<?php

namespace App\Http\Services\Shared;

use App\Models\User;
use App\Models\Ushering\SeatingPlan;

/**
 * Which chairs of a seating plan are occupied.
 */
class SeatService
{
    /**
     * The version changes when the admin edits the plan, so an open page knows it must load again.
     */
    public function state(SeatingPlan $plan): array
    {
        return [
            'version' => $plan->updated_at->timestamp,
            'occupied' => $plan->seats()->get(['row_index', 'seat_number'])
                ->map(fn($seat) => "{$seat->row_index}-{$seat->seat_number}")
                ->all(),
        ];
    }

    /**
     * Set one chair. It is set, not switched, so two ushers who tap the same chair agree.
     */
    public function mark(SeatingPlan $plan, User $user, int $row, int $seat, bool $occupied): void
    {
        abort_if($seat > ($plan->rowSizes()[$row] ?? 0), 422, 'This seat is not in the plan.');

        $chair = ['row_index' => $row, 'seat_number' => $seat];

        if ($occupied) {
            $plan->seats()->createOrFirst($chair, ['marked_by' => $user->id]);
        } else {
            $plan->seats()->where($chair)->delete();
        }
    }
}
