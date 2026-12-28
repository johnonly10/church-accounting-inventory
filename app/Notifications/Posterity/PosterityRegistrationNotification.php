<?php

namespace App\Notifications\Posterity;

use App\Models\Posterity\PosterityRegistration;
use App\Notifications\Concerns\WarmEmail;
use App\Support\ChurchWebsite;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * For a new registration, or when the time or place of the event changed.
 */
class PosterityRegistrationNotification extends Notification
{
    use Queueable, WarmEmail;

    public function __construct(public PosterityRegistration $registration, public bool $changed = false) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $event = $this->registration->event;
        $child = $this->registration->participant->name;

        $mail = $this->warmMail($notifiable)
            ->subject(($this->changed ? 'Changed: ' : 'Registered: ') . $event->name)
            ->line($this->changed
                ? "The time or place of **{$event->name}** changed. {$child} is still registered. These are the new details:"
                : "We are happy to share that {$child} is registered for **{$event->name}**!")
            ->line($event->schedule())
            ->line("Place: {$event->location}");

        if ($this->registration->consent) {
            return $mail->line("Thank you for trusting us with {$child}. We look forward to seeing you!")
                ->action('See the registration', ChurchWebsite::route('member.posterity.index'));
        }

        return $mail->line("We still need your permission before {$child} can join.")
            ->line("Thank you for trusting us with {$child}. We look forward to seeing you!")
            ->action('Give permission', route('member.posterity.consent.create', $this->registration));
    }
}
