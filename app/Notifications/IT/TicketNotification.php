<?php

namespace App\Notifications\IT;

use App\Models\IT\SupportTicket;
use App\Models\User;
use App\Notifications\Concerns\WarmEmail;
use App\Support\Notice;
use App\Support\SiteUrl;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class TicketNotification extends Notification
{
    use Queueable, WarmEmail;

    // event: created, assigned, reply, or the new status of the ticket
    public function __construct(public SupportTicket $ticket, public string $event, public ?string $note = null) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $forIt = $notifiable->can('tickets.manage');
        [$subject, $line] = $forIt ? $this->textForIt() : $this->textForCreator();

        $mail = $this->warmMail($notifiable)
            ->subject("{$subject} ({$this->ticket->ticket_number})")
            ->line($line)
            ->line("Ticket: **{$this->ticket->subject}**");

        if ($forIt) {
            $mail->line("Priority: {$this->ticket->priorityLabel()}. Category: {$this->ticket->categoryLabel()}.");
        }

        if (filled($this->note)) {
            $mail->line('"' . Str::limit($this->note, 500) . '"');
        }

        return $mail
            ->action('Open the ticket', SiteUrl::to(route($forIt ? 'it.tickets.show' : 'support.tickets.show', $this->ticket, false)))
            ->line($forIt ? 'Thank you for keeping our website running so everyone can serve well!' : 'Thank you for your patience and for helping us take care of our website!');
    }

    private function textForIt(): array
    {
        $critical = $this->ticket->priority === 'critical' ? 'Critical: ' : '';

        return match ($this->event) {
            'created' => [$critical . 'A new support ticket', 'Someone from our church team needs your help with the website.'],
            'assigned' => [$critical . 'A support ticket for you', 'A support ticket was given to you. We are grateful for your help!'],
            'closed' => ['The fix works', 'Good news! The person who reported this problem said that it is fixed.'],
            'open' => ['A ticket was opened again', 'The problem is not gone yet, so this ticket was opened again. Could you please have another look?'],
            default => ['A new reply on a ticket', 'There is a new reply on a support ticket.'],
        };
    }

    private function textForCreator(): array
    {
        return match ($this->event) {
            'acknowledged' => ['We received your ticket', 'Our IT team has seen your ticket' . ($this->ticket->assignee ? ", and {$this->ticket->assignee->name} is taking care of it." : ' and will take care of it.')],
            'in_progress' => ['We are working on it', 'Our IT team is now working on your ticket.'],
            'waiting' => ['We need a little more information', 'To help you well, our IT team needs a little more information. Please open the ticket and reply when you have a moment.'],
            'resolved' => ['Your ticket is resolved', 'Good news! Our IT team says the problem is fixed. Please try it, then open the ticket to tell us if it works.'],
            'closed' => ['Your ticket is closed', 'Your ticket is complete and now closed. If the problem comes back, you can open it again.'],
            'open' => ['Your ticket was opened again', 'Our IT team opened your ticket again to have another look.'],
            default => ['A reply to your ticket', 'Our IT team replied to your ticket.'],
        };
    }

    public function toSite(User $user): ?Notice
    {
        $forIt = $user->can('tickets.manage');
        [$title, $text] = $forIt ? $this->textForIt() : $this->textForCreator();

        return new Notice('support', $title, "{$this->ticket->ticket_number}: {$this->ticket->subject}. {$text}",
            route($forIt ? 'it.tickets.show' : 'support.tickets.show', $this->ticket, false), "ticket.{$this->ticket->id}.{$this->event}",
            $this->ticket->priority === 'critical' && $forIt ? 'warning' : ($this->event === 'resolved' ? 'success' : 'info'));
    }
}
