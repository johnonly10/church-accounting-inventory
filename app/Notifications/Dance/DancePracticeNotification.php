<?php

namespace App\Notifications\Dance;

use App\Models\Dance\DancePractice;
use App\Models\User;
use App\Notifications\Concerns\WarmEmail;
use App\Support\ChurchWebsite;
use App\Support\Notice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DancePracticeNotification extends Notification
{
    use Queueable, WarmEmail;

    public function __construct(public DancePractice $practice) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $event = $this->practice->musicEvent;

        $mail = $this->warmMail($notifiable)
            ->subject('Dance ' . lcfirst($this->practice->title()))
            ->line('We are excited to practice with you' . ($event ? " for **{$event->name}**" : '') . '! Here is your dance practice:')
            ->line("**{$this->practice->schedule()}**, {$this->practice->location}");

        if ($this->practice->notes) {
            $mail->line($this->practice->notes);
        }

        $mail->line("[Add to Google Calendar]({$this->practice->googleCalendarUrl('Dance')})");

        $this->askToTellUs($mail)
            ->line('Thank you for your time and your willing heart. We look forward to dancing with you!');

        return $notifiable->roletype === 'MEMBER'
            ? $mail->action('See my schedule', ChurchWebsite::route('member.profiles.index', ['tab' => 'ministry']))
            : $mail;
    }

    public function toSite(User $user): ?Notice
    {
        return new Notice('ministry', 'Dance ' . lcfirst($this->practice->title()), "{$this->practice->schedule()}, {$this->practice->location}. We look forward to dancing with you!", Notice::schedule($user), "dance-practice.{$this->practice->id}");
    }
}
