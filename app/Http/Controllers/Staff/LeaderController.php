<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Leader\StoreLeaderRequest;
use App\Http\Services\Staff\LeaderService;
use App\Models\Staff\Leader;
use Illuminate\Http\Request;

class LeaderController extends Controller
{
    public function __construct(private LeaderService $leaderService) {}

    public function index(Request $request)
    {
        $leaders = $this->leaderService->getPaginateLeader($request);

        return view('staff.leaders.index', compact('leaders'));
    }

    public function create()
    {
        return view('staff.leaders.create');
    }

    public function store(StoreLeaderRequest $request)
    {
        $this->leaderService->create($request->validated());

        return redirect()->route('leader.leaders.index')->with('success', 'Leader Successfully Added');
    }

    public function edit(Leader $leader)
    {
        return view('staff.leaders.edit', compact('leader'));
    }

    public function update(StoreLeaderRequest $request, Leader $leader)
    {
        $this->leaderService->update($leader, $request->validated());

        return redirect()->route('leader.leaders.index')->with('success', "Leader's Information Successfully Updated");
    }

    public function archived(Request $request)
    {
        $leaders = $this->leaderService->getArchiveLeader($request);

        return view('staff.leaders.archive', compact('leaders'));
    }

    public function archive(Leader $leader)
    {
        $this->leaderService->archive($leader);

        return redirect()->route('leader.leaders.index')->with('success', 'Leader Successfully Archived');
    }

    public function restore($id)
    {
        $this->leaderService->restore($id);

        return redirect()->route('leader.leaders.archived')->with('success', 'Leader Successfully Restored');
    }

    public function forceDelete($id)
    {
        $this->leaderService->forceDelete($id);

        return redirect()->route('leader.leaders.archived')->with('success', 'Leader Permanently Deleted');
    }
}
