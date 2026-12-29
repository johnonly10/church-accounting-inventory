<?php

namespace App\Http\Services\Notifications;

use App\Http\Services\Security\AuditLogger;
use App\Models\Staff\Ministry;
use App\Models\User;
use App\Support\Notice;
use Illuminate\Database\Eloquent\Builder;

// News of the church, sent to the bell of the people who should know
class AnnouncementService
{
    public function __construct(private SiteNotifier $notifier, private AuditLogger $audit) {}

    public function audiences(): array
    {
        return ['all' => 'Everyone with an account', 'members' => 'Members', 'office' => 'Everyone who works in the back office']
            + Ministry::orderBy('name')->get()->mapWithKeys(fn($ministry) => ["ministry-{$ministry->id}" => $ministry->name])->all();
    }

    // Returns how many people get it
    public function send(User $by, array $data): int
    {
        $people = $this->people($data['audience'])->whereKeyNot($by->id);
        $count = $people->count();
        $notice = new Notice('announcement', $data['title'], $data['message'], route('notifications.index', ['category' => 'announcement'], false), level: $data['important'] ? 'warning' : 'info');

        if ($count) {
            $this->notifier->tell(fn() => $people->lazyById(), $notice, $by);
            $this->audit->log('announcement.sent', null, ['audience' => $data['audience'], 'people' => $count]);
        }

        return $count;
    }

    private function people(string $audience): Builder
    {
        return match ($audience) {
            'all' => User::query(),
            'members' => User::where('roletype', 'MEMBER'),
            'office' => User::whereIn('roletype', User::OFFICE_ROLES),
            default => $this->ministry(Ministry::findOrFail((int) substr($audience, 9))),
        };
    }

    // Its members, and the admins who manage it
    private function ministry(Ministry $ministry): Builder
    {
        return User::where(fn($query) => $query->where('ministry_id', $ministry->id)
            ->when($ministry->roletype, fn($q) => $q->orWhere('roletype', $ministry->roletype)));
    }
}
