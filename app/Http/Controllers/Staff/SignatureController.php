<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\Signature\SaveSignatureRequest;
use App\Http\Services\Staff\PositionService;
use App\Http\Services\Staff\SignatureService;
use App\Models\Staff\Signature;
use Illuminate\Http\Request;

class SignatureController extends Controller
{
    public function __construct(private SignatureService $signatureService, private PositionService $positionService) {}

    public function index(Request $request)
    {
        $signatures = $this->signatureService->getPaginatedSignatures($request);

        return view('staff.signatures.index', compact('signatures'));
    }

    public function create()
    {
        $positions = $this->positionService->options();

        return view('staff.signatures.create', compact('positions'));
    }

    public function store(SaveSignatureRequest $request)
    {
        $this->signatureService->create($request->validated());

        return redirect()->route('staff.signatures.index')->with('success', 'Signature Successfully Created');
    }

    public function edit(Signature $signature)
    {
        $positions = $this->positionService->selectable($signature->position_id);

        return view('staff.signatures.edit', compact('signature', 'positions'));
    }

    public function update(SaveSignatureRequest $request, Signature $signature)
    {
        $this->signatureService->update($signature, $request->validated());

        return redirect()->route('staff.signatures.index')->with('success', 'Signature Successfully Updated');
    }

    public function archived(Request $request)
    {
        $signatures = $this->signatureService->getArchivedSignatures($request);

        return view('staff.signatures.archive', compact('signatures'));
    }

    public function archive(Signature $signature)
    {
        $this->signatureService->archive($signature);

        return redirect()->route('staff.signatures.index')->with('success', 'Signature Successfully Archived');
    }

    public function restore($id)
    {
        $this->signatureService->restore($id);

        return redirect()->route('staff.signatures.archived')->with('success', 'Signature Successfully Restored');
    }

    public function forceDelete($id)
    {
        $this->signatureService->forceDelete($id);

        return redirect()->route('staff.signatures.archived')->with('success', 'Signature Successfully Deleted');
    }
}
