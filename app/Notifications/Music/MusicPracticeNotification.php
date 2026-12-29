<?php

namespace App\Notifications\Music;

use App\Models\Music\MusicEvent;
use App\Models\User;
use App\Notifications\Concerns\WarmEmail;
use App\Support\ChurchWebsite;
use App\Support\Notice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

// When and where to practice, for which event, and what the person sings or plays there
class MusicPracticeNotification extends Notification
{
    use Queueable, WarmEmail;

    public function __construct(public Collection $practices, public ?MusicEvent $event = null) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $for = $this->event ? " for {$this->event->name}" : '';
        $mail = $this->warmMail($notifiable);

        if ($this->practices->isEmpty()) {
            return $this->website($mail
                ->subject("Music practices cancelled{$for}")
                ->line("We want to let you know that there are no more practices{$for}.")
                ->line('Thank you for your understanding and your willing heart.'), $notifiable);
        }

        $count = $this->practices->count();
        $mail->subject('Music ' . ($count === 1 ? 'practice' : 'practices') . $for)
            ->line("We are excited to practice with you{$for}! " . ($count === 1 ? 'Here is your music practice:' : "Here are your {$count} music practices:"));

        $parts = $this->event?->assignments()->where('user_id', $notifiable->id)->pluck('part') ?? collect();
        $role = $parts->isEmpty() ? '' : "Your role: {$parts->join(', ', ' and ')}.";

        foreach ($this->practices as $practice) {
            $mail->line("**{$practice->schedule()}**, {$practice->location}");

            if ($practice->notes) {
                $mail->line($practice->notes);
            }

            $mail->line("[Add to Google Calendar]({$practice->googleCalendarUrl('Music', $role)})");
        }

        if ($this->event) {
            if ($role) {
                $mail->line($role);
            }

            $mail->line("The event is on {$this->event->schedule()}" . ($this->event->location ? ", {$this->event->location}." : '.'));

            $songs = $this->event->lineup()->with('song')->get();

            if ($songs->isNotEmpty()) {
                $mail->line('Songs: ' . $songs->map(fn($item) => $item->label())->join(', '));
            }
        }

        $this->askToTellUs($mail)
            ->line('Thank you for your time and your willing heart. We look forward to making music with you!');

        return $this->website($mail, $notifiable);
    }

    // Members see their schedule in their account, the admins on the pages of the ministry
    private function website(MailMessage $mail, object $notifiable): MailMessage
    {
        $url = match ($notifiable->roletype) {
            'MEMBER' => ChurchWebsite::route('member.profiles.index', ['tab' => 'ministry']),
            'MUSIC' => ChurchWebsite::route('music.practices.index'),
            default => null,
        };

        return $url ? $mail->line('Please check the website for more information.')->action('See my schedule', $url) : $mail;
    }

    public function toSite(User $user): ?Notice
    {
        $for = $this->event ? " for {$this->event->name}" : '';
        $first = $this->practices->first();
        $more = $this->practices->count() - 1;

        return new Notice('ministry',
            ($first ? 'Music practice' : 'Music practices cancelled') . $for,
            $first ? "{$first->schedule()}, {$first->location}" . ($more ? ", and {$more} more" : '') . '. We look forward to making music with you!' : 'There are no more practices. Thank you for your understanding.',
            Notice::schedule($user), 'music-practice.' . ($this->event?->id ? "event.{$this->event->id}" : $first?->id), $first ? 'info' : 'warning');
    }
}
