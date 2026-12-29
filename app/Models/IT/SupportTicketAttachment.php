<?php

namespace App\Models\IT;

use Illuminate\Database\Eloquent\Model;

class SupportTicketAttachment extends Model
{
    // Private files. They are only opened through TicketAttachmentController
    public const DISK = 'local';

    public const UPDATED_AT = null;

    protected $fillable = ['message_id', 'file_path', 'original_filename', 'mime_type', 'file_size'];

    public function isPicture(): bool
    {
        return in_array($this->mime_type, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true);
    }

    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class, 'ticket_id');
    }

    public function message()
    {
        return $this->belongsTo(SupportTicketMessage::class, 'message_id');
    }
}
