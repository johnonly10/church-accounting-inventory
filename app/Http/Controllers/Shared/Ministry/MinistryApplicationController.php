<?php

namespace App\Http\Controllers\Shared\Ministry;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shared\Application\AnswerRequest;
use App\Http\Requests\Shared\Application\InterviewRequest;
use App\Http\Requests\Shared\Application\SaveOpeningRequest;
use App\Http\Services\Shared\Ministry\MinistryApplicationService;
use App\Models\Shared\MinistryApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Applications to a ministry. Each ministry extends this with its own service.
 */
abstract class MinistryApplicationController extends Controller
{
    public function __construct(protected MinistryApplicationService $applicationService) {}

    public function index(Request $request)
    {
        $applications = $this->applicationService->getPaginatedApplications($request);

        // The list got shorter since this address was opened.
        if ($applications->isEmpty() && $applications->currentPage() > 1) {
            return redirect($applications->url($applications->lastPage()));
        }

        return $this->page('index', [
            'applications' => $applications,
            'opening' => $this->applicationService->opening(),
        ]);
    }

    /**
     * Open or close applications, and set the number of slots.
     */
    public function opening(SaveOpeningRequest $request)
    {
        $this->applicationService->saveOpening($request->validated());

        return redirect()->route("{$this->area()}.applications.index")->with('success', 'Application Settings Successfully Saved');
    }

    public function show(MinistryApplication $application)
    {
        $this->authorizeFor($application);

        return $this->page('show', [
            'application' => $application->load(['user.department', 'user.leader', 'user.ministry', 'ministry', 'interviewer', 'decider']),
            'opening' => $this->applicationService->opening(),
            'team' => $this->applicationService->team(),
        ]);
    }

    public function interview(InterviewRequest $request, MinistryApplication $application)
    {
        $this->authorizeFor($application);

        $problem = $this->applicationService->setInterview($application, $request->validated());

        return $this->answered($application, $problem, $application->fresh()->interviewLabel() . ' Successfully Saved');
    }

    public function accept(AnswerRequest $request, MinistryApplication $application)
    {
        $this->authorizeFor($application);

        return $this->answered($application, $this->applicationService->accept($application, $request->user(), $request->validated('reply')), 'Application Successfully Accepted');
    }

    public function decline(AnswerRequest $request, MinistryApplication $application)
    {
        $this->authorizeFor($application);

        return $this->answered($application, $this->applicationService->decline($application, $request->user(), $request->validated('reply')), 'Application Successfully Declined');
    }

    private function answered(MinistryApplication $application, ?string $problem, string $message)
    {
        if (!$problem && !$this->applicationService->notify($application)) {
            $problem = 'The email could not be sent, but everything else was saved. Please tell the applicant yourself.';
        }

        return redirect()->route("{$this->area()}.applications.show", $application)
            ->with($problem ? 'error' : 'success', $problem ?? "{$message}. The applicant was emailed.");
    }

    /**
     * An admin only opens the applications of their own ministry.
     */
    private function authorizeFor(MinistryApplication $application): void
    {
        Gate::authorize("{$this->area()}.applications", $application);
    }

    private function area(): string
    {
        return strtolower($this->applicationService->role());
    }

    private function page(string $view, array $data)
    {
        return view("ministry.applications.{$view}", $data + ['area' => $this->area()]);
    }
}
