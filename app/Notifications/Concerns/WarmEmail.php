<?php

namespace App\Notifications\Concerns;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;

/**
 * The greeting and the end that all emails of the ministries share.
 */
trait WarmEmail
{
    protected function warmMail(User $user): MailMessage
    {
        // Two spaces at the end of a line start a new line in the email.
        return (new MailMessage)
            ->greeting("Hello {$user->name}!")
            ->line('Warm greetings from the EWMC Family!')
            ->salutation("With love and blessings,  \n**The EWMC Family**  \n" . config('church.name'));
    }

    protected function askToTellUs(MailMessage $mail): MailMessage
    {
        return $mail->line('If something happens and you are not available, please let us know.');
    }
}
