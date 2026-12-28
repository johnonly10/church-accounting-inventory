<?php

namespace App\Http\Controllers\Posterity;

use App\Http\Controllers\Controller;
use App\Http\Requests\Posterity\StorePosterityRegistrationRequest;
use App\Http\Services\Posterity\PosterityEventService;
use App\Http\Services\Posterity\PosterityParticipantService;
use App\Http\Services\Posterity\PosterityRegistrationService;
use App\Models\Posterity\PosterityEvent;
use App\Models\Posterity\PosterityRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Admins read all registrations. Guardians register their own children.
 */
class PosterityRegistrationController extends Controller
{
    public function __construct(
        private PosterityRegistrationService $registrationService,
        private PosterityParticipantService $participantService,
    ) {}

    public function index(Request $request)
    {
        return view('posterity.registrations.index', ['registrations' => $this->registrationService->getPaginatedRegistrations($request)]);
    }

    /**
     * The page of a guardian: open events, their registrations and their children.
     */
    public function family(Request $request, PosterityEventService $events)
    {
        return view('member.posterity.index', [
            'user' => $request->user(),
            'events' => $events->open(),
            'registrations' => $this->registrationService->forGuardian($request->user()),
            'children' => $this->participantService->childrenOf($request->user()),
        ]);
    }

    public function create(Request $request, PosterityEvent $event)
    {
        if ($reason = $event->closedReason()) {
            return redirect()->route('member.posterity.index')->with('error', $reason);
        }

        return view('member.posterity.register', [
            'user' => $request->user(),
            'event' => $event,
            'children' => $this->participantService->childrenOf($request->user()),
        ]);
    }

    /**
     * After the registration, the guardian goes on to the consent.
     */
    public function store(StorePosterityRegistrationRequest $request, PosterityEvent $event)
    {
        $result = $this->registrationService->register($event, $request->user(), $request->validated());

        return $result instanceof PosterityRegistration
            ? redirect()->route('member.posterity.consent.create', $result)->with('success', 'Your child is registered. One more step: your permission.')
            : back()->withInput()->with('error', $result);
    }

    public function destroy(PosterityRegistration $registration)
    {
        Gate::authorize('cancel', $registration);
        $problem = $this->registrationService->cancel($registration);

        return redirect()->route('member.posterity.index')->with($problem ? 'error' : 'success', $problem ?? 'The registration was cancelled.');
    }
}
