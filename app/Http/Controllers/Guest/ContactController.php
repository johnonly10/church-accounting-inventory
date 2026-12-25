<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreContactRequest;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        return view('guest.contact', compact('user'));
    }

    /**
     * Save a message for the leaders. The name and email are always those of the signed-in person.
     */
    public function store(StoreContactRequest $request)
    {
        if (!Contact::ready()) {
            return back()->withInput()->with('error', 'Messages cannot be sent right now. Please try again later.');
        }

        Contact::create([
            'name' => $request->user()->name,
            'email' => $request->user()->email,
            'message' => $request->validated('message'),
        ]);

        return redirect()->route('contact.index')->with('success', 'Message Successfully Sent');
    }
}
