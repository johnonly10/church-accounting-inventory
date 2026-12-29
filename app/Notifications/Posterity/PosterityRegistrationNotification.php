<?php

namespace App\Notifications\Posterity;

use App\Models\Posterity\PosterityRegistration;
use App\Models\User;
use App\Notifications\Concerns\WarmEmail;
use App\Support\ChurchWebsite;
use App\Support\Notice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// For a new registration, or when the time or place of the event changed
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

    public function toSite(User $user): ?Notice
    {
        $event = $this->registration->event;
        $needsConsent = !$this->registration->consent;

        // No name of the child here, only on the page
        return new Notice('event',
            ($this->changed ? 'New time or place: ' : 'Registered: ') . $event->name,
            "{$event->schedule()}, {$event->location}." . ($needsConsent ? ' We still need your permission for your child.' : ''),
            $needsConsent ? route('member.posterity.consent.create', $this->registration, false) : route('member.posterity.index', absolute: false),
            "posterity-registration.{$this->registration->id}", $this->changed || $needsConsent ? 'warning' : 'success', !$this->changed);
    }
}
