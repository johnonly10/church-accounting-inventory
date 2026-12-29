<?php

namespace App\Http\Services\IT;

use App\Http\Services\Shared\NotificationSender;
use App\Models\IT\SupportTicket;
use App\Models\User;
use App\Notifications\IT\TicketNotification;

class TicketNotificationService
{
    public function __construct(private NotificationSender $sender) {}

    // The assigned person, or the whole IT team when nobody has the ticket
    public function tellIt(SupportTicket $ticket, string $event, ?string $note, User $by): void
    {
        $assignee = $ticket->assignee?->can('tickets.manage') ? $ticket->assignee : null;
        $people = $assignee ? collect([$assignee]) : User::withPermission('tickets.manage')->get();

        $this->sender->send($people->reject(fn(User $user) => $user->is($by)), new TicketNotification($ticket, $event, $note));
    }

    public function tellCreator(SupportTicket $ticket, string $event, ?string $note, User $by): void
    {
        // Someone who left the office can no longer open the ticket
        if ($ticket->creator?->can('view', $ticket) && !$ticket->creator->is($by)) {
            $this->sender->send([$ticket->creator], new TicketNotification($ticket, $event, $note));
        }
    }
}
