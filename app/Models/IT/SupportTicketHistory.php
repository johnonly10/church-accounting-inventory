<?php

namespace App\Models\IT;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class SupportTicketHistory extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['old_status', 'new_status', 'remarks'];

    public function person()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function label(): string
    {
        return match ($this->old_status) {
            null => 'Ticket created',
            $this->new_status => 'Updated',
            default => SupportTicket::STATUSES[$this->old_status] . ' to ' . SupportTicket::STATUSES[$this->new_status],
        };
    }
}
