<?php

namespace App\Http\Controllers\Posterity;

use App\Http\Controllers\Controller;
use App\Http\Requests\Posterity\StorePosterityConsentRequest;
use App\Http\Services\Posterity\PosterityConsentService;
use App\Models\Posterity\PosterityConsent;
use App\Models\Posterity\PosterityRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PosterityConsentController extends Controller
{
    public function __construct(private PosterityConsentService $consentService) {}

    /**
     * What a guardian signed, for the admins.
     */
    public function show(PosterityConsent $consent)
    {
        Gate::authorize('manage', $consent);

        return view('posterity.consents.show', ['consent' => $this->consentService->load($consent)]);
    }

    public function create(Request $request, PosterityRegistration $registration)
    {
        Gate::authorize('create', [PosterityConsent::class, $registration]);

        if ($registration->status !== 'registered' || $registration->consent) {
            return redirect()->route('member.posterity.index');
        }

        return view('member.posterity.consent', [
            'user' => $request->user(),
            'registration' => $registration->load(['event', 'participant']),
            'statement' => $this->consentService->statement($registration),
        ]);
    }

    public function store(StorePosterityConsentRequest $request, PosterityRegistration $registration)
    {
        $problem = $this->consentService->sign($registration, $request->user(), $request->validated());

        return redirect()->route('member.posterity.index')->with($problem ? 'error' : 'success', $problem ?? 'Thank you. Your permission was saved.');
    }
}
