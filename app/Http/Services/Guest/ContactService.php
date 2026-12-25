<?php

namespace App\Http\Services\Guest;

use App\Models\Leader\Contact;
use App\Models\User;

class ContactService
{
    /**
     * Save a message for the leaders. The name and email are always those of the signed-in person.
     * False when messages cannot be saved on this site yet.
     */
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
