<?php

namespace App\Http\Services\Leader;

use App\Http\Services\Notifications\SiteNotifier;
use App\Mail\ContactReplied;
use App\Models\Leader\Contact;
use App\Models\User;
use App\Support\Notice;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    public function __construct(private SiteNotifier $notifier) {}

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

    // Save the reply and email it. False when one of them failed, so nothing was saved
    public function sendReply(Contact $contact, User $sender, string $reply): bool
    {
        try {
            DB::transaction(function () use ($contact, $sender, $reply) {
                $contact->replies()->create([
                    'user_id' => $sender->id,
                    'reply' => $reply,
                ]);

                Mail::to($contact->email)->send(new ContactReplied($contact, $reply));
            });
        } catch (\Throwable $e) {
            report($e);

            return false;
        }

        $this->notifier->tell(fn() => User::where('email', $contact->email)->get(), new Notice('message', 'We answered your message', 'Thank you for writing to us. Please read our answer in your email.', key: "contact.{$contact->id}", level: 'success'));

        return true;
    }

    // The "log" and "array" mailers only write to a file. Nothing reaches the person
    public function canEmail(): bool
    {
        return !in_array(config('mail.default'), ['log', 'array'], true);
    }
}
