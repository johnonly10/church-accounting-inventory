<?php

namespace App\Http\Controllers\Posterity;

use App\Http\Controllers\Controller;
use App\Http\Requests\Posterity\StorePosterityAttendanceRequest;
use App\Http\Requests\Posterity\UpdatePosterityAttendanceRequest;
use App\Http\Services\Posterity\PosterityAttendanceService;
use App\Models\Posterity\PosterityAttendance;
use App\Models\Posterity\PosterityEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PosterityAttendanceController extends Controller
{
    public function __construct(private PosterityAttendanceService $attendanceService) {}

    public function index(Request $request)
    {
        Gate::authorize('manage', PosterityAttendance::class);

        return view('posterity.attendance.index', ['events' => $this->attendanceService->getPaginatedEvents($request)]);
    }

    public function show(PosterityEvent $event)
    {
        Gate::authorize('manage', PosterityAttendance::class);

        return view('posterity.attendance.show', ['event' => $event, 'registrations' => $this->attendanceService->registrations($event)]);
    }

    public function store(StorePosterityAttendanceRequest $request, PosterityEvent $event)
    {
        return $this->back($event->id, $this->attendanceService->mark($event, $request->validated('attendance'), $request->user()));
    }

    public function update(UpdatePosterityAttendanceRequest $request, PosterityAttendance $attendance)
    {
        return $this->back(
            $attendance->registration->posterity_event_id,
            $this->attendanceService->correct($attendance, $request->validated('status'), $request->user()),
        );
    }

    private function back(int $event, ?string $problem)
    {
        return redirect()->route('posterity.attendance.show', $event)
            ->with($problem ? 'error' : 'success', $problem ?? 'Attendance saved. The parents get an email.');
    }
}
