<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Ministry\StoreMinistryRequest;
use App\Http\Requests\Staff\Ministry\UpdateMinistryRequest;
use App\Http\Services\Staff\MinistryService;
use App\Models\Staff\Ministry;
use Illuminate\Http\Request;

class MinistryController extends Controller
{
    public function __construct(private MinistryService $ministryService) {}

    public function index(Request $request)
    {
        $ministries = $this->ministryService->getPaginateMinistry($request);

        return view('staff.ministry.index', compact('ministries'));
    }

    public function create()
    {
        return view('staff.ministry.create');
    }

    public function store(StoreMinistryRequest $request)
    {
        $this->ministryService->create($request->validated());

        return redirect()->route('leader.ministries.index')->with('success', 'Ministry Successfully Created');
    }

    public function edit(Ministry $ministry)
    {
        return view('staff.ministry.edit', compact('ministry'));
    }

    public function update(UpdateMinistryRequest $request, Ministry $ministry)
    {
        $this->ministryService->update($ministry, $request->validated());

        return redirect()->route('leader.ministries.index')->with('success', 'Ministry Successfully Updated');
    }

    public function archived(Request $request)
    {
        $ministries = $this->ministryService->getArchiveMinistry($request);

        return view('staff.ministry.archive', compact('ministries'));
    }

    public function archive(Ministry $ministry)
    {
        $this->ministryService->archive($ministry);

        return redirect()->route('leader.ministries.index')->with('success', 'Ministry Successfully Archived');
    }

    public function restore($id)
    {
        $this->ministryService->restore($id);

        return redirect()->route('leader.ministries.archived')->with('success', 'Ministry Successfully Restored');
    }

    public function forceDelete($id)
    {
        $this->ministryService->forceDelete($id);

        return redirect()->route('leader.ministries.archived')->with('success', 'Ministry Successfully Deleted');
    }
}
