<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leader\Pepsol\Type\StoreTypeRequest;
use App\Http\Requests\Leader\Pepsol\Type\UpdateTypeRequest;
use App\Http\Services\Leader\PepsolTypeService;
use App\Models\Leader\PepsolType;
use Illuminate\Http\Request;

class LPepsolTypesController extends Controller
{
    public function __construct(private PepsolTypeService $pepsolTypeService) {}

    public function index(Request $request)
    {
        $types = $this->pepsolTypeService->getPaginatedTypes($request);

        return view('leader.pepsol.type.index', compact('types'));
    }

    public function create()
    {
        return view('leader.pepsol.type.create');
    }

    public function store(StoreTypeRequest $request)
    {
        $this->pepsolTypeService->create($request->validated());

        return redirect()->route('leader.pepsol-types.index')->with('success', 'Pepsol Type Successfully Created');
    }

    public function edit(PepsolType $pepsolType)
    {
        return view('leader.pepsol.type.edit', compact('pepsolType'));
    }

    public function update(UpdateTypeRequest $request, PepsolType $pepsolType)
    {
        $this->pepsolTypeService->update($pepsolType, $request->validated());

        return redirect()->route('leader.pepsol-types.index')->with('success', 'Pepsol Type Successfully Updated');
    }

    public function archived(Request $request)
    {
        $types = $this->pepsolTypeService->getArchivedTypes($request);

        return view('leader.pepsol.type.archive', compact('types'));
    }

    public function archive(PepsolType $pepsolType)
    {
        $this->pepsolTypeService->archive($pepsolType);

        return redirect()->route('leader.pepsol-types.index')->with('success', 'Pepsol Type Successfully Archived');
    }

    public function restore($id)
    {
        $this->pepsolTypeService->restore($id);

        return redirect()->route('leader.pepsol-types.archived')->with('success', 'Pepsol Type Successfully Restored');
    }

    public function forceDelete($id)
    {
        $this->pepsolTypeService->forceDelete($id);

        return redirect()->route('leader.pepsol-types.archived')->with('success', 'Pepsol Type Successfully Deleted');
    }
}
