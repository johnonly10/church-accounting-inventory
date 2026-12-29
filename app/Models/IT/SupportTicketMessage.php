<?php

namespace App\Models\IT;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class SupportTicketMessage extends Model
{
    protected $fillable = ['message', 'visibility'];

    protected $attributes = ['visibility' => 'public'];

    public function isInternal(): bool
    {
        return $this->visibility === 'internal';
    }

    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class, 'ticket_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function attachments()
    {
        return $this->hasMany(SupportTicketAttachment::class, 'message_id');
    }
}
