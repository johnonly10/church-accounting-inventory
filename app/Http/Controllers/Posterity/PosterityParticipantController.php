<?php

namespace App\Http\Controllers\Posterity;

use App\Http\Controllers\Controller;
use App\Http\Requests\Posterity\UpdatePosterityParticipantRequest;
use App\Http\Services\Posterity\PosterityParticipantService;
use App\Http\Services\Security\AuditLogger;
use App\Models\Posterity\PosterityParticipant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Admins read the details of the children. Guardians keep them up to date.
 */
class PosterityParticipantController extends Controller
{
    public function __construct(private PosterityParticipantService $participantService, private AuditLogger $audit) {}

    public function index(Request $request)
    {
        return view('posterity.participants.index', ['participants' => $this->participantService->getPaginatedParticipants($request)]);
    }

    public function show(PosterityParticipant $participant)
    {
        Gate::authorize('manage', $participant);
        $this->audit->log('viewed', $participant);

        return view('posterity.participants.show', [
            'participant' => $participant->load(['guardian', 'registrations' => ['event', 'consent', 'attendance']]),
        ]);
    }

    public function edit(Request $request, PosterityParticipant $participant)
    {
        Gate::authorize('update', $participant);

        return view('member.posterity.child', ['user' => $request->user(), 'child' => $participant]);
    }

    public function update(UpdatePosterityParticipantRequest $request, PosterityParticipant $participant)
    {
        $this->participantService->update($participant, $request->validated());

        return redirect()->route('member.posterity.index')->with('success', 'The details were saved.');
    }
}
