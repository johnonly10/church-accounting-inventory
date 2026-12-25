<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leader\Pepsol\Name\StoreNameRequest;
use App\Http\Requests\Leader\Pepsol\Name\UpdateNameRequest;
use App\Http\Services\Leader\PepsolNameService;
use App\Models\Leader\PepsolName;
use Illuminate\Http\Request;

class LPepsolNameController extends Controller
{
    public function __construct(private PepsolNameService $pepsolNameService) {}

    public function index(Request $request)
    {
        $pepsolNames = $this->pepsolNameService->getPaginatedNames($request);

        return view('leader.pepsol.names.index', compact('pepsolNames'));
    }

    public function create()
    {
        return view('leader.pepsol.names.create');
    }

    public function store(StoreNameRequest $request)
    {
        $this->pepsolNameService->create($request->validated());

        return redirect()->route('leader.pepsol-names.index')->with('success', 'Pepsol Name created successfully.');
    }

    public function edit(PepsolName $pepsolName)
    {
        return view('leader.pepsol.names.edit', compact('pepsolName'));
    }

    public function update(UpdateNameRequest $request, PepsolName $pepsolName)
    {
        $this->pepsolNameService->update($pepsolName, $request->validated());

        return redirect()->route('leader.pepsol-names.index')->with('success', 'Pepsol Name updated successfully.');
    }

    public function destroy(PepsolName $pepsolName)
    {
        if (!$this->pepsolNameService->delete($pepsolName)) {
            return redirect()->route('leader.pepsol-names.index')
                ->with('error', 'This name still has lessons. Move them to another name or delete them first.');
        }

        return redirect()->route('leader.pepsol-names.index')->with('success', 'Pepsol Name deleted successfully.');
    }
}
