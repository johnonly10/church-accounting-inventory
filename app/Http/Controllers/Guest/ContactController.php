<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guest\Contact\StoreContactRequest;
use App\Http\Services\Guest\ContactService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(private ContactService $contactService) {}

    public function index(Request $request)
    {
        $user = $request->user();

        return view('guest.contact', compact('user'));
    }

    public function store(StoreContactRequest $request)
    {
        if (!$this->contactService->send($request->user(), $request->validated('message'))) {
            return back()->withInput()->with('error', 'Messages cannot be sent right now. Please try again later.');
        }

        return redirect()->route('contact.index')->with('success', 'Message Successfully Sent');
    }
}
