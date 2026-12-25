<?php

namespace App\Http\Controllers\Media;

use App\Http\Controllers\Controller;
use App\Http\Requests\Media\StoreMediaAssignmentRequest;
use App\Http\Requests\Media\UpdateMediaAssignmentRequest;
use App\Http\Services\Media\MediaAssignmentService;
use App\Http\Services\Media\MediaMemberService;
use App\Models\Media\MediaAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MediaAssignmentController extends Controller
{
    public function __construct(
        private MediaAssignmentService $assignmentService,
        private MediaMemberService $memberService,
    ) {}

    public function index(Request $request)
    {
        return view('media.assignments.index', ['assignments' => $this->assignmentService->getPaginatedAssignments($request)]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function store(StoreMediaAssignmentRequest $request)
    {
        return $this->saved($this->assignmentService->create($request->validated()), 'Assignment Successfully Created');
    }

    public function edit(MediaAssignment $assignment)
    {
        Gate::authorize('manage', $assignment);

        return $this->form($assignment);
    }

    public function update(UpdateMediaAssignmentRequest $request, MediaAssignment $assignment)
    {
        return $this->saved($this->assignmentService->update($assignment, $request->validated()), 'Assignment Successfully Updated');
    }

    public function destroy(MediaAssignment $assignment)
    {
        Gate::authorize('manage', $assignment);
        $this->assignmentService->delete($assignment);

        return $this->saved(null, 'Assignment Successfully Deleted');
    }

    private function form(?MediaAssignment $assignment)
    {
        return view('media.assignments.form', [
            'assignment' => $assignment,
            'events' => $this->assignmentService->occasionOptions($assignment),
            'people' => $this->memberService->options($assignment?->user),
            'duties' => MediaAssignmentService::DUTIES,
        ]);
    }

    /**
     * With a problem, back to the form with everything still filled in.
     */
    private function saved(?string $problem, string $message)
    {
        return $problem
            ? back()->withInput()->withErrors(['user_id' => $problem])
            : redirect()->route('media.assignments.index')->with('success', $message);
    }
}
