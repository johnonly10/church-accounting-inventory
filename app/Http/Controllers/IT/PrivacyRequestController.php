<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Http\Requests\Privacy\UpdatePrivacyRequestRequest;
use App\Http\Services\Privacy\PrivacyRequestService;
use App\Http\Services\Security\AuditLogger;
use App\Models\Privacy\PrivacyRequest;
use Illuminate\Http\Request;

// People who use a right of the Data Privacy Act
class PrivacyRequestController extends Controller
{
    public function __construct(private PrivacyRequestService $requests, private AuditLogger $audit) {}

    public function index(Request $request)
    {
        return view('it.privacy-requests.index', ['requests' => $this->requests->paginate($request)]);
    }

    public function edit(PrivacyRequest $privacyRequest)
    {
        $this->audit->log('viewed', $privacyRequest);

        return view('it.privacy-requests.edit', ['item' => $privacyRequest->load('user')]);
    }

    public function update(UpdatePrivacyRequestRequest $request, PrivacyRequest $privacyRequest)
    {
        $this->requests->update($privacyRequest, $request->validated(), $request->user());

        return redirect()->route('it.privacy-requests.index')->with('success', 'The request was saved.');
    }
}
