<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Position\StorePositionRequest;
use App\Http\Requests\Staff\Position\UpdatePositionRequest;
use App\Http\Services\Staff\PositionService;
use App\Models\Staff\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function __construct(private PositionService $positionService) {}

    public function index(Request $request)
    {
        $positions = $this->positionService->getPaginatePosition($request);

        return view('staff.positions.index', compact('positions'));
    }

    public function create()
    {
        return view('staff.positions.create');
    }

    public function store(StorePositionRequest $request)
    {
        $this->positionService->create($request->validated());

        return redirect()->route('leader.positions.index')->with('success', 'Position Successfully Created');
    }

    public function edit(Position $position)
    {
        return view('staff.positions.edit', compact('position'));
    }

    public function update(UpdatePositionRequest $request, Position $position)
    {
        $this->positionService->update($position, $request->validated());

        return redirect()->route('leader.positions.index')->with('success', 'Position Successfully Updated');
    }

    public function archived(Request $request)
    {
        $positions = $this->positionService->getArchivePosition($request);

        return view('staff.positions.archive', compact('positions'));
    }

    public function archive(Position $position)
    {
        $this->positionService->archive($position);

        return redirect()->route('leader.positions.index')->with('success', 'Position Successfully Archived');
    }

    public function restore($id)
    {
        $this->positionService->restore($id);

        return redirect()->route('leader.positions.archived')->with('success', 'Position Successfully Restored');
    }

    public function forceDelete($id)
    {
        if (!$this->positionService->forceDelete($id)) {
            return redirect()->route('leader.positions.archived')->with('error', 'This position is still used by a signature, so it can only stay archived.');
        }

        return redirect()->route('leader.positions.archived')->with('success', 'Position Successfully Deleted');
    }
}
