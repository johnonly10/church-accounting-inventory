<?php

namespace App\Http\Services\Leader;

use App\Mail\ContactReplied;
use App\Models\Leader\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    public function getPaginatedContacts(Request $request)
    {
        if (!Contact::ready()) {
            return new LengthAwarePaginator([], 0, 10);
        }

        return Contact::with('latestReply')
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
            ->withQueryString();
    }

    public function find($id): Contact
    {
        abort_unless(Contact::ready(), 404);

        return Contact::with('latestReply.user')->findOrFail($id);
    }

    /**
     * Email the reply, then save it. False when the email failed, so nothing was saved.
     */
    public function sendReply(Contact $contact, User $sender, string $reply): bool
    {
        try {
            Mail::to($contact->email)->send(new ContactReplied($contact, $reply));
        } catch (\Throwable $e) {
            report($e);

            return false;
        }

        $contact->replies()->create([
            'user_id' => $sender->id,
            'reply' => $reply,
        ]);

        return true;
    }

    /**
     * The "log" and "array" mailers only write to a file. Nothing reaches the person.
     */
    public function canEmail(): bool
    {
        return !in_array(config('mail.default'), ['log', 'array'], true);
    }
}
