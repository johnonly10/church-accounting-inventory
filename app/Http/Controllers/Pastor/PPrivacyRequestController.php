<?php

namespace App\Http\Controllers\Pastor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Privacy\UpdatePrivacyRequestRequest;
use App\Http\Services\Privacy\PrivacyRequestService;
use App\Http\Services\Security\AuditLogger;
use App\Models\Privacy\PrivacyRequest;
use Illuminate\Http\Request;

class PPrivacyRequestController extends Controller
{
    public function __construct(private PrivacyRequestService $requests, private AuditLogger $audit) {}

    public function index(Request $request)
    {
        return view('pastor.privacy-requests.index', ['requests' => $this->requests->paginate($request)]);
    }

    public function edit(PrivacyRequest $privacyRequest)
    {
        $this->audit->log('viewed', $privacyRequest);

        return view('pastor.privacy-requests.edit', ['item' => $privacyRequest->load('user')]);
    }

    public function update(UpdatePrivacyRequestRequest $request, PrivacyRequest $privacyRequest)
    {
        $this->requests->update($privacyRequest, $request->validated(), $request->user());

        return redirect()->route('pastor.privacy-requests.index')->with('success', 'The request was saved.');
    }
}
