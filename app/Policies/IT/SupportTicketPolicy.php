<?php

namespace App\Policies\IT;

use App\Models\IT\SupportTicket;
use App\Models\User;

class SupportTicketPolicy
{
    // IT, and the person who reported it
    public function view(User $user, SupportTicket $ticket): bool
    {
        return $user->can('tickets.manage') || ($user->can('tickets.create') && $ticket->created_by === $user->id);
    }

    public function reply(User $user, SupportTicket $ticket): bool
    {
        return $this->view($user, $ticket) && $ticket->status !== 'closed';
    }

    public function changeStatus(User $user, SupportTicket $ticket): bool
    {
        return $this->view($user, $ticket);
    }

    public function manage(User $user, SupportTicket $ticket): bool
    {
        return $user->can('tickets.manage');
    }
}
