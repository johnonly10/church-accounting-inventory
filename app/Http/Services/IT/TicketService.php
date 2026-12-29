<?php

namespace App\Http\Services\IT;

use App\Http\Services\Concerns\FiltersByDate;
use App\Http\Services\Security\AuditLogger;
use App\Models\IT\SupportTicket;
use App\Models\IT\SupportTicketAttachment;
use App\Models\IT\SupportTicketMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketService
{
    use FiltersByDate;

    public const ORDERS = ['oldest' => 'Oldest', 'updated' => 'Last updated', 'priority' => 'Most urgent'];

    public function __construct(private TicketNotificationService $notifications, private AuditLogger $audit) {}

    // All tickets for IT, or only the ones a person reported
    public function paginate(Request $request, ?User $creator = null)
    {
        $search = $request->input('search');
        $assigned = $request->input('assigned');

        $query = SupportTicket::with(['creator', 'assignee'])
            ->when($creator, fn($q) => $q->where('created_by', $creator->id))
            ->when(filled($search), fn($q) => $q->where(fn($or) => $or
                ->where('ticket_number', 'like', "%{$search}%")
                ->orWhere('subject', 'like', "%{$search}%")
                ->orWhereHas('creator', fn($user) => $user->where('name', 'like', "%{$search}%"))))
            ->when($assigned === 'nobody', fn($q) => $q->whereNull('assigned_to'))
            ->when(filled($assigned) && $assigned !== 'nobody', fn($q) => $q->where('assigned_to', $assigned));

        foreach (['status', 'priority', 'category'] as $filter) {
            $query->when($request->filled($filter), fn($q) => $q->where($filter, $request->input($filter)));
        }

        $this->betweenDates($query, $request);

        match ($request->input('order')) {
            'oldest' => $query->oldest('id'),
            'updated' => $query->latest('updated_at'),
            'priority' => $query->orderByRaw("CASE WHEN status IN ('resolved', 'closed') THEN 1 ELSE 0 END, FIELD(priority, 'critical', 'high', 'medium', 'low')"),
            default => null,
        };

        return $query->latest('id')->paginate(10)->withQueryString();
    }

    public function countByStatus(?User $creator = null): Collection
    {
        $counts = SupportTicket::toBase()
            ->when($creator, fn($q) => $q->where('created_by', $creator->id))
            ->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return collect(SupportTicket::STATUSES)->map(fn($label, $status) => (int) ($counts[$status] ?? 0));
    }

    public function countCritical(): int
    {
        return SupportTicket::unfinished()->where('priority', 'critical')->count();
    }

    // Names of the IT team, and the person who has the ticket now
    public function people(?SupportTicket $ticket = null): Collection
    {
        return User::withPermission('tickets.manage')->orderBy('name')->pluck('name', 'id')
            ->union($ticket?->assignee ? [$ticket->assignee->id => $ticket->assignee->name] : []);
    }

    public function details(SupportTicket $ticket, User $user): SupportTicket
    {
        $public = fn($query) => $user->can('tickets.manage') ? $query : $query->where('visibility', 'public');

        return $ticket->load([
            'creator', 'assignee',
            'attachments' => fn($query) => $query->whereNull('message_id'),
            'messages' => fn($query) => $public($query)->with(['sender', 'attachments'])->orderBy('id'),
            'histories' => fn($query) => $query->with('person')->orderByDesc('id'),
        ]);
    }

    public function create(User $by, array $data, ?UploadedFile $file): SupportTicket
    {
        $ticket = $this->saveWithFile($file, function (?string $path) use ($by, $data, $file) {
            $ticket = new SupportTicket($data);
            $ticket->created_by = $by->id;
            $ticket->save();
            $this->addHistory($ticket, null, $by);
            $this->attach($ticket, $file, $path, $by);

            return $ticket;
        });

        $this->audit->log('ticket.created', $ticket, ['priority' => $ticket->priority]);
        $this->notifications->tellIt($ticket, 'created', $ticket->description, $by);

        return $ticket;
    }

    // Returns an error message, or null when the ticket is theirs
    public function accept(SupportTicket $ticket, User $by): ?string
    {
        return DB::transaction(function () use ($ticket, $by) {
            $current = $this->lock($ticket);

            if ($current->assigned_to && $current->assigned_to !== $by->id) {
                return "{$current->assignee->name} already has this ticket.";
            }

            $this->update($ticket, ['assigned_to' => $by->id, 'priority' => $current->priority], $by);

            return null;
        });
    }

    // Someone who gets an open ticket has seen it, so it becomes acknowledged
    public function update(SupportTicket $ticket, array $data, User $by): void
    {
        $person = isset($data['assigned_to']) ? (int) $data['assigned_to'] : null;

        [$ticket, $newPerson, $before] = DB::transaction(function () use ($ticket, $data, $person, $by) {
            $ticket = $this->lock($ticket);
            $before = $ticket->only(['status', 'priority']);
            $newPerson = $ticket->assigned_to !== $person;
            $notes = [];

            $ticket->priority = $data['priority'];
            $ticket->assigned_to = $person;

            if ($newPerson) {
                $ticket->unsetRelation('assignee');
                $notes[] = $ticket->assignee ? "Assigned to {$ticket->assignee->name}." : 'Nobody is assigned.';
                $ticket->status = $person && $ticket->status === 'open' ? 'acknowledged' : $ticket->status;
            }

            if ($ticket->isDirty('priority')) {
                $notes[] = 'Priority changed from ' . SupportTicket::PRIORITIES[$before['priority']] . " to {$ticket->priorityLabel()}.";
            }

            $ticket->save();

            if ($notes) {
                $this->addHistory($ticket, $before['status'], $by, implode(' ', $notes));
            }

            return [$ticket, $newPerson, $before];
        });

        if ($newPerson) {
            $this->audit->log('ticket.assigned', $ticket, ['to_account' => $person]);

            if ($person) {
                $this->notifications->tellIt($ticket, 'assigned', null, $by);
            }
        }

        if ($before['priority'] !== $ticket->priority) {
            $this->audit->log('ticket.priority', $ticket, ['from' => $before['priority'], 'to' => $ticket->priority]);
        }

        if ($before['status'] !== $ticket->status) {
            $this->audit->log('ticket.status', $ticket, ['from' => $before['status'], 'to' => $ticket->status]);
            $this->notifications->tellCreator($ticket, $ticket->status, null, $by);
        }
    }

    // Returns an error message, or null when it worked
    public function changeStatus(SupportTicket $ticket, string $status, ?string $remarks, User $by): ?string
    {
        $changed = DB::transaction(function () use ($ticket, $status, $remarks, $by) {
            $ticket = $this->lock($ticket);

            return in_array($status, $ticket->nextStatuses($by), true) ? $this->moveTo($ticket, $status, $remarks, $by) : null;
        });

        if (!$changed) {
            return 'Someone already changed this ticket. Please look at it again.';
        }

        $by->can('tickets.manage')
            ? $this->notifications->tellCreator($changed, $status, $remarks, $by)
            : $this->notifications->tellIt($changed, $status, $remarks, $by);

        return null;
    }

    // Returns an error message, or null when it was sent
    public function reply(SupportTicket $ticket, array $data, ?UploadedFile $file, User $by): ?string
    {
        $fromIt = $by->can('tickets.manage');

        $message = $this->saveWithFile($file, function (?string $path) use ($ticket, $data, $file, $by, $fromIt) {
            $current = $this->lock($ticket);

            if ($current->status === 'closed') {
                return null;
            }

            $message = new SupportTicketMessage($data);
            $message->ticket_id = $current->id;
            $message->sender_id = $by->id;
            $message->save();
            $this->attach($current, $file, $path, $by, $message);
            $current->touch();

            // The answer IT was waiting for
            if (!$fromIt && $current->status === 'waiting') {
                $this->moveTo($current, 'in_progress', 'New reply received.', $by);
            }

            return $message;
        });

        if (!$message) {
            return 'This ticket was closed. Open it again to write a reply.';
        }

        if ($message->isInternal()) {
            $this->audit->log('ticket.note', $ticket);
        } elseif ($fromIt) {
            $this->notifications->tellCreator($ticket, 'reply', $message->message, $by);
        } else {
            $this->notifications->tellIt($ticket, 'reply', $message->message, $by);
        }

        return null;
    }

    private function lock(SupportTicket $ticket): SupportTicket
    {
        return SupportTicket::lockForUpdate()->findOrFail($ticket->id);
    }

    private function moveTo(SupportTicket $ticket, string $status, ?string $remarks, User $by): SupportTicket
    {
        $before = $ticket->status;
        $ticket->status = $status;
        $ticket->resolved_at = match ($status) {
            'resolved' => now(),
            'closed' => $ticket->resolved_at,
            default => null,
        };
        $ticket->closed_at = $status === 'closed' ? now() : null;
        $ticket->save();

        $this->addHistory($ticket, $before, $by, $remarks);
        $this->audit->log('ticket.status', $ticket, ['from' => $before, 'to' => $status]);

        return $ticket;
    }

    private function addHistory(SupportTicket $ticket, ?string $before, User $by, ?string $remarks = null): void
    {
        $history = $ticket->histories()->make(['old_status' => $before, 'new_status' => $ticket->status, 'remarks' => $remarks]);
        $history->changed_by = $by->id;
        $history->save();
    }

    private function attach(SupportTicket $ticket, ?UploadedFile $file, ?string $path, User $by, ?SupportTicketMessage $message = null): void
    {
        if (!$path) {
            return;
        }

        $attachment = $ticket->attachments()->make([
            'message_id' => $message?->id,
            'file_path' => $path,
            'original_filename' => Str::substr($file->getClientOriginalName(), -150),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);
        $attachment->uploaded_by = $by->id;
        $attachment->save();
    }

    // The file is removed again when the rest is not saved
    private function saveWithFile(?UploadedFile $file, callable $save): SupportTicket|SupportTicketMessage|null
    {
        $disk = Storage::disk(SupportTicketAttachment::DISK);
        $path = $file?->store('support-tickets', SupportTicketAttachment::DISK) ?: null;

        if ($file && !$path) {
            throw new \RuntimeException('The attachment of a ticket could not be saved.');
        }

        try {
            $saved = DB::transaction(fn() => $save($path));
        } catch (\Throwable $e) {
            $path && $disk->delete($path);

            throw $e;
        }

        if (!$saved && $path) {
            $disk->delete($path);
        }

        return $saved;
    }
}
