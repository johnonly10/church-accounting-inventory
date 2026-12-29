<?php

namespace App\Policies\IT;

use App\Models\IT\SupportTicketAttachment;
use App\Models\User;

class SupportTicketAttachmentPolicy
{
    // Files of internal notes are only for IT
    public function view(User $user, SupportTicketAttachment $attachment): bool
    {
        return $user->can('view', $attachment->ticket)
            && (!$attachment->message?->isInternal() || $user->can('tickets.manage'));
    }
}
