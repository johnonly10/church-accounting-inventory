<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\Ministry\StoreApplicationRequest;
use App\Http\Services\Member\MinistryApplicationService;
use Illuminate\Http\Request;

class MMinistryApplicationController extends Controller
{
    public function __construct(private MinistryApplicationService $applicationService) {}

    public function store(StoreApplicationRequest $request)
    {
        $problem = $this->applicationService->apply($request->user(), $request->validated());

        return $problem ? $this->back('error', $problem) : $this->back('success', 'Your application was sent.');
    }

    public function destroy(Request $request)
    {
        return $this->applicationService->withdraw($request->user())
            ? $this->back('success', 'Your application was cancelled.')
            : $this->back('error', 'This application was already answered.');
    }

    private function back(string $type, string $message)
    {
        return redirect()->route('member.profiles.index', ['tab' => 'ministry'])->with($type, $message);
    }
}
