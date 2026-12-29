<?php

namespace App\Http\Services\Guest;

use App\Http\Services\Notifications\SiteNotifier;
use App\Models\Leader\Contact;
use App\Models\User;
use App\Support\Notice;

class ContactService
{
    public function __construct(private SiteNotifier $notifier) {}

    // Uses the name and email of the account. Returns false when messages cannot be saved
    public function send(User $user, string $message): bool
    {
        if (!Contact::ready()) {
            return false;
        }

        $contact = Contact::create([
            'name' => $user->name,
            'email' => $user->email,
            'message' => $message,
        ]);

        $this->notifier->tellPermission('messages.notify', new Notice('message', 'A new message', "{$user->name} wrote to the church.", route('leader.contacts.show', $contact->id, false)));

        return true;
    }
}
