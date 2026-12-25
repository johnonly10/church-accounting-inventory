<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shared\Seating\MarkSeatRequest;
use App\Http\Services\Shared\SeatService;
use App\Models\Ushering\SeatingPlan;
use Illuminate\Http\Request;

/**
 * The occupied chairs, for the drawing on the pages of members and ushering admins.
 */
class SeatController extends Controller
{
    public function __construct(private SeatService $seatService) {}

    public function index(Request $request, SeatingPlan $seatingPlan)
    {
        abort_unless($seatingPlan->isOpenTo($request->user()), 403);

        return response()->json($this->seatService->state($seatingPlan));
    }

    public function update(MarkSeatRequest $request, SeatingPlan $seatingPlan)
    {
        // The admin changed the plan after this page was opened, so the chair may be another one now.
        abort_if($request->integer('version') !== $seatingPlan->updated_at->timestamp, 409, 'The plan was changed.');

        $this->seatService->mark($seatingPlan, $request->user(), $request->integer('row'), $request->integer('seat'), $request->boolean('occupied'));

        return response()->json($this->seatService->state($seatingPlan));
    }
}
