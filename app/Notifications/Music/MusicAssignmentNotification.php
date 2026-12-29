<?php

namespace App\Notifications\Music;

use App\Models\Music\MusicAssignment;
use App\Models\User;
use App\Notifications\Concerns\WarmEmail;
use App\Support\Notice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MusicAssignmentNotification extends Notification
{
    use Queueable, WarmEmail;

    public function __construct(public MusicAssignment $assignment) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $event = $this->assignment->musicEvent;
        $parts = $event->assignments()->where('user_id', $notifiable->id)->pluck('part')->join(', ', ' and ');

        $mail = $this->warmMail($notifiable)
            ->subject("Music assignment: {$event->name}")
            ->line("We are happy to share that you will serve with the music team at **{$event->name}** as: **{$parts}**.")
            ->line($event->schedule() . ($event->location ? ", {$event->location}" : ''));

        $songs = $event->lineup()->with('song')->get();

        if ($songs->isNotEmpty()) {
            $mail->line('Songs: ' . $songs->map(fn($item) => $item->label())->join(', '));
        }

        return $this->askToTellUs($mail)
            ->line('Thank you for sharing your gift of music. May every song bring glory to God!');
    }

    public function toSite(User $user): ?Notice
    {
        $event = $this->assignment->musicEvent;

        return new Notice('ministry', "Music team at {$event->name}", $event->schedule() . '. Thank you for sharing your gift of music!', Notice::schedule($user), "music.{$event->id}");
    }
}
