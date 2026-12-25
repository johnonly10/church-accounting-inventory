<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Leader\Contact\SendReplyRequest;
use App\Http\Services\Leader\ContactService;
use App\Models\Leader\Contact;
use Illuminate\Http\Request;

class LContactController extends Controller
{
    public function __construct(private ContactService $contactService) {}

    public function index(Request $request)
    {
        $ready = Contact::ready();
        $contacts = $this->contactService->getPaginatedContacts($request);

        return view('leader.contact.index', compact('contacts', 'ready'));
    }

    public function show($id)
    {
        $contact = $this->contactService->find($id);

        return view('leader.contact.show', compact('contact'));
    }

    public function reply($id)
    {
        $contact = $this->contactService->find($id);

        if ($contact->latestReply) {
            return $this->alreadyReplied($contact);
        }

        return view('leader.contact.reply', compact('contact'));
    }

    public function sendReply(SendReplyRequest $request, $id)
    {
        $contact = $this->contactService->find($id);

        if ($contact->latestReply) {
            return $this->alreadyReplied($contact);
        }

        if (!$this->contactService->sendReply($contact, $request->user(), $request->validated('reply_message'))) {
            return back()->withInput()
                ->with('error', 'The email could not be sent, so the reply was not saved. Check the email settings, then try again.');
        }

        return redirect()->route('leader.contacts.index')->with('success', $this->contactService->canEmail()
            ? 'Reply sent successfully to ' . $contact->email
            : 'Reply saved. It was not emailed, because email is not set up on this site.');
    }

    public function destroy($id)
    {
        $this->contactService->find($id)->delete();

        return redirect()->route('leader.contacts.index')->with('success', 'Contact deleted successfully.');
    }

    private function alreadyReplied(Contact $contact)
    {
        return redirect()->route('leader.contacts.show', $contact->id)
            ->with('error', 'This message has already been replied to.');
    }
}
