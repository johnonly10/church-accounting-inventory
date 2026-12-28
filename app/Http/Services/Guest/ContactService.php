<?php

namespace App\Http\Services\Guest;

use App\Models\Leader\Contact;
use App\Models\User;

class ContactService
{
    // Uses the name and email of the account. Returns false when messages cannot be saved
    public function send(User $user, string $message): bool
    {
        if (!Contact::ready()) {
            return false;
        }

        Contact::create([
            'name' => $user->name,
            'email' => $user->email,
            'message' => $message,
        ]);

        return true;
    }
}
