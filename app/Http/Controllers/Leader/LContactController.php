<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Mail\ContactReplied;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class LContactController extends Controller
{
    public function index(Request $request)
    {
        $ready = Contact::ready();

        $contacts = $ready
            ? Contact::with('latestReply')
                ->when($request->filled('search'), function ($query) use ($request) {
                    $search = '%' . $request->input('search') . '%';
                    $query->where(fn($q) => $q->where('name', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('message', 'like', $search));
                })
                ->when($request->input('status') === 'pending', fn($query) => $query->doesntHave('replies'))
                ->when($request->input('status') === 'replied', fn($query) => $query->has('replies'))
                ->latest()
                ->latest('id')
                ->paginate(10)
                ->withQueryString()
            : new LengthAwarePaginator([], 0, 10);

        return view('leader.contact.index', compact('contacts', 'ready'));
    }

    public function show($id)
    {
        $contact = $this->find($id);

        return view('leader.contact.show', compact('contact'));
    }

    public function reply($id)
    {
        $contact = $this->find($id);

        if ($contact->latestReply) {
            return redirect()->route('leader.contacts.show', $contact->id)
                ->with('error', 'This message has already been replied to.');
        }

        return view('leader.contact.reply', compact('contact'));
    }

    public function sendReply(Request $request, $id)
    {
        $request->validate([
            'reply_message' => 'required|string|min:10|max:5000',
        ]);

        $contact = $this->find($id);

        if ($contact->latestReply) {
            return redirect()->route('leader.contacts.show', $contact->id)
                ->with('error', 'This message has already been replied to.');
        }

        try {
            Mail::to($contact->email)->send(new ContactReplied($contact, $request->reply_message));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()
                ->with('error', 'The email could not be sent, so the reply was not saved. Check the email settings, then try again.');
        }

        $contact->replies()->create([
            'user_id' => Auth::id(),
            'reply' => $request->reply_message,
        ]);

        // These mailers only write to a file. Nothing reaches the person.
        $message = in_array(config('mail.default'), ['log', 'array'], true)
            ? 'Reply saved. It was not emailed, because email is not set up on this site.'
            : 'Reply sent successfully to ' . $contact->email;

        return redirect()->route('leader.contacts.index')->with('success', $message);
    }

    public function destroy($id)
    {
        $this->find($id)->delete();

        return redirect()->route('leader.contacts.index')
            ->with('success', 'Contact deleted successfully.');
    }

    private function find($id): Contact
    {
        abort_unless(Contact::ready(), 404);

        return Contact::with('latestReply.user')->findOrFail($id);
    }
}
