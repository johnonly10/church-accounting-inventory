<?php

namespace App\Models\Privacy;

use App\Casts\EncryptedText;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Someone who uses a right of the Data Privacy Act. Handled by the pastors.
 */
class PrivacyRequest extends Model
{
    protected $fillable = ['reference', 'user_id', 'type', 'status', 'name', 'email', 'details', 'notes', 'handled_by', 'confirmed_at', 'closed_at'];

    protected $casts = [
        'name' => EncryptedText::class,
        'email' => EncryptedText::class,
        'details' => EncryptedText::class,
        'notes' => EncryptedText::class,
        'confirmed_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public const TYPES = [
        'access' => 'See the information you keep about me',
        'correction' => 'Correct my information',
        'erasure' => 'Delete or block my information',
        'objection' => 'Object to a use, or withdraw my consent',
        'complaint' => 'Privacy complaint',
        'other' => 'Another privacy question',
    ];

    /** What a pastor can choose. "unconfirmed" waits for the person's email. */
    public const STATUSES = [
        'new' => 'New',
        'in_progress' => 'Being worked on',
        'completed' => 'Completed',
        'declined' => 'Declined, with a reason',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type];
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? 'Waiting for the email to be confirmed';
    }

    public function isClosed(): bool
    {
        return in_array($this->status, ['completed', 'declined'], true);
    }
}
