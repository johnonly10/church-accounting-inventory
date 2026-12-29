<?php

namespace App\Models\IT;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    public const CATEGORIES = [
        'login' => 'Login / Authentication Issues',
        'access' => 'Account Access Issues',
        'error' => 'Website Errors',
        'database' => 'Database Issues',
        'bug' => 'System Bugs',
        'interface' => 'User Interface Issues',
        'performance' => 'Performance Issues',
        'email' => 'Email / Notification Issues',
        'upload' => 'File Upload Issues',
        'other' => 'Other Technical Issues',
    ];

    public const PRIORITIES = ['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical'];

    public const STATUSES = [
        'open' => 'Open',
        'acknowledged' => 'Acknowledged',
        'in_progress' => 'In Progress',
        'waiting' => 'Waiting for Response',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ];

    public const MODULES = [
        'home' => 'Home page',
        'accounts' => 'Sign in and accounts',
        'users' => 'Users',
        'events' => 'Events',
        'pepsol' => 'Pepsol lessons and quizzes',
        'contact' => 'Contact messages',
        'finance' => 'Finance and reports',
        'ushering' => 'Ushering',
        'music' => 'Music',
        'dance' => 'Dance',
        'media' => 'Media',
        'maintenance' => 'Maintenance',
        'posterity' => 'Posterity',
        'other' => 'Other',
    ];

    // From each status, where IT can move the ticket
    private const NEXT = [
        'open' => ['acknowledged', 'in_progress', 'waiting', 'resolved'],
        'acknowledged' => ['in_progress', 'waiting', 'resolved'],
        'in_progress' => ['waiting', 'resolved'],
        'waiting' => ['in_progress', 'resolved'],
        'resolved' => ['closed', 'open'],
        'closed' => ['open'],
    ];

    protected $fillable = ['subject', 'category', 'priority', 'description', 'affected_module'];

    protected $attributes = ['status' => 'open', 'priority' => 'medium'];

    protected $casts = ['resolved_at' => 'datetime', 'closed_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(fn(self $ticket) => $ticket->ticket_number = null);
        static::created(function (self $ticket) {
            $ticket->ticket_number = sprintf('IT-%s-%05d', $ticket->created_at->format('Y'), $ticket->id);
            $ticket->saveQuietly();
        });
    }

    // The person who reported it can only confirm the fix or open the ticket again
    public function nextStatuses(User $user): array
    {
        $next = self::NEXT[$this->status];

        return $user->can('tickets.manage') ? $next : array_values(array_intersect($next, ['closed', 'open']));
    }

    public function scopeUnfinished($query)
    {
        return $query->whereNotIn('status', ['resolved', 'closed']);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status];
    }

    public function priorityLabel(): string
    {
        return self::PRIORITIES[$this->priority];
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category];
    }

    public function moduleLabel(): string
    {
        return self::MODULES[$this->affected_module];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function messages()
    {
        return $this->hasMany(SupportTicketMessage::class, 'ticket_id');
    }

    public function attachments()
    {
        return $this->hasMany(SupportTicketAttachment::class, 'ticket_id');
    }

    public function histories()
    {
        return $this->hasMany(SupportTicketHistory::class, 'ticket_id');
    }
}
