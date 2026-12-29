<?php

namespace App\Http\Services\Notifications;

use App\Models\User;
use App\Support\Notice;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

// The notifications of one person. Everything starts from $user, so nobody reaches those of someone else
class NotificationService
{
    public function __construct(private SiteNotifier $notifier) {}

    // For the bell. A page never fails because of it
    public function summary(User $user): array
    {
        $row = rescue(fn() => $user->notifications()->reorder()->toBase()
            ->selectRaw('COUNT(CASE WHEN read_at IS NULL THEN 1 END) as unread, MAX(created_at) as newest')->first(), report: false);

        return ['unread' => (int) $row?->unread, 'newest' => $row?->newest ? strtotime($row->newest) : 0];
    }

    public function latest(User $user): array
    {
        return $this->summary($user) + [
            'items' => $user->notifications()->limit(8)->get()->map(fn($notification) => $this->show($notification))->all(),
        ];
    }

    public function paginate(User $user, Request $request)
    {
        [$show, $category, $search] = array_map(fn($name) => is_string($value = $request->input($name)) ? $value : '', ['show', 'category', 'search']);

        return $user->notifications()
            ->when($show === 'unread', fn($query) => $query->whereNull('read_at'))
            ->when($show === 'read', fn($query) => $query->whereNotNull('read_at'))
            ->when(isset(Notice::CATEGORIES[$category]), fn($query) => $query->where('data->category', $category))
            ->when(filled($search), fn($query) => $query->where(fn($q) => $q
                ->whereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(data, '$.title'))) LIKE ?", ['%' . mb_strtolower($search) . '%'])
                ->orWhereRaw("LOWER(JSON_UNQUOTE(JSON_EXTRACT(data, '$.message'))) LIKE ?", ['%' . mb_strtolower($search) . '%'])))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn($notification) => $this->show($notification));
    }

    // Marks it as read. Returns the page it is about
    public function open(User $user, string $id): string
    {
        $notification = $this->find($user, $id);
        $this->mark($user, $notification, true);
        $url = $notification->data['url'] ?? null;

        return Notice::isSafeUrl($url) ? $url : route('notifications.index', absolute: false);
    }

    public function setRead(User $user, string $id, bool $read): void
    {
        $this->mark($user, $this->find($user, $id), $read);
    }

    public function readAll(User $user): void
    {
        if ($user->unreadNotifications()->update(['read_at' => now()])) {
            $this->notifier->signal([$user->id]);
        }
    }

    public function delete(User $user, string $id): void
    {
        $this->find($user, $id)->delete();
        $this->notifier->signal([$user->id]);
    }

    // Unread ones stay, so nothing is lost by accident
    public function deleteRead(User $user): int
    {
        return $user->readNotifications()->delete();
    }

    private function find(User $user, string $id): DatabaseNotification
    {
        return $user->notifications()->findOrFail($id);
    }

    private function mark(User $user, DatabaseNotification $notification, bool $read): void
    {
        if ($notification->read() !== $read) {
            $read ? $notification->markAsRead() : $notification->markAsUnread();
            // The other tabs and devices of this person
            $this->notifier->signal([$user->id]);
        }
    }

    private function show(DatabaseNotification $notification): array
    {
        $data = $notification->data;
        $category = isset(Notice::CATEGORIES[$data['category'] ?? '']) ? $data['category'] : 'announcement';

        return [
            'id' => $notification->id,
            'title' => $data['title'] ?? 'Notification',
            'message' => $data['message'] ?? '',
            'category' => Notice::CATEGORIES[$category],
            'icon' => $category,
            'level' => $data['level'] ?? 'info',
            'quiet' => $data['quiet'] ?? false,
            'read' => $notification->read(),
            'time' => $notification->created_at->timestamp,
            'when' => $notification->created_at->diffForHumans(),
            'date' => $notification->created_at->format('l, F j, Y, g:i A'),
            'url' => route('notifications.open', $notification->id, false),
            'delete' => route('notifications.destroy', $notification->id, false),
        ];
    }
}
