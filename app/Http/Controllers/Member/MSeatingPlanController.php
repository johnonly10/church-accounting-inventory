<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Ushering\SeatingPlan;
use Illuminate\Http\Request;

class MSeatingPlanController extends Controller
{
    /**
     * The drawing of the room, where the facilitators mark the chairs that are occupied.
     */
    public function show(Request $request, SeatingPlan $seatingPlan)
    {
        abort_unless($seatingPlan->isOpenTo($request->user()), 403);

        return view('member.seating-plan', [
            'user' => $request->user(),
            'plan' => $seatingPlan->load(['rows', 'event', 'facilitators.user']),
        ]);
    }
}
