<?php

namespace App\Http\Controllers\Privacy;

use App\Http\Controllers\Controller;
use App\Http\Requests\Privacy\StorePrivacyRequestRequest;
use App\Http\Services\Privacy\PrivacyRequestService;
use App\Models\Privacy\PrivacyRequest;
use Illuminate\Http\Request;

/**
 * The public form for the rights of the Data Privacy Act.
 */
class PrivacyRequestController extends Controller
{
    public function __construct(private PrivacyRequestService $requests) {}

    public function create(Request $request)
    {
        return view('guest.legal.privacy-requests', ['user' => $request->user(), 'mine' => $this->requests->mine($request->user())]);
    }

    public function store(StorePrivacyRequestRequest $request)
    {
        $saved = $this->requests->submit($request->validated(), $request->user());

        return redirect()->route('privacy-requests.create')->with('sent', $saved->status === 'new'
            ? "Thank you. We received your request. Its number is {$saved->reference}."
            : 'Thank you. Please open the email we just sent and confirm that the request is yours. We start when that is done.');
    }

    public function confirm(string $reference)
    {
        $this->requests->confirm(PrivacyRequest::where('reference', $reference)->firstOrFail());

        return redirect()->route('privacy-requests.create')->with('sent', "Thank you. Your request {$reference} is confirmed, and we will write to you.");
    }
}
