<?php

namespace App\Http\Services\Notifications;

use App\Events\NotificationsChanged;
use App\Models\User;
use App\Notifications\SiteNotification;
use App\Support\Notice;
use Closure;
use Illuminate\Support\Facades\Cache;
use PDOException;

// The hosting has Swoole, whose own defer() would be used without this line
use function Illuminate\Support\defer;

// Puts notifications in the bell of people and tells their open pages
class SiteNotifier
{
    // Saved after the page loads. Both arguments can be functions: the people are then
    // looked up later, and each person can get a notice of their own, or null for none
    public function tell(iterable|Closure $users, Notice|Closure $notice, ?User $except = null, bool $always = false): void
    {
        defer(fn() => $this->tellNow($users, $notice, $except), always: $always);
    }

    // Everyone whose role has this permission, see config/permissions.php
    public function tellPermission(string $permission, Notice|Closure $notice, ?User $except = null, bool $always = false): void
    {
        $this->tell(fn() => User::withPermission($permission)->get(), $notice, $except, $always);
    }

    public function tellRole(string $role, Notice|Closure $notice, ?User $except = null): void
    {
        $this->tell(fn() => User::where('roletype', $role)->get(), $notice, $except);
    }

    // For code that already runs after the page. A problem here never stops the rest
    public function tellNow(iterable|Closure $users, Notice|Closure $notice, ?User $except = null): void
    {
        try {
            $this->deliver($users instanceof Closure ? $users() : $users, $notice, $except);
        } catch (PDOException $e) {
            // Not report(): that raises an alert, and an alert is a notification again
            logger()->error('A notification could not be saved. Is the notifications table there?', ['error' => $e::class, 'code' => $e->getCode()]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    // The open pages of these people look again. The website works the same when Reverb is down
    public function signal(array $userIds): void
    {
        if (!$userIds || config('broadcasting.default') !== 'reverb' || Cache::has('reverb-down')) {
            return;
        }

        try {
            foreach (array_chunk($userIds, NotificationsChanged::LIMIT) as $some) {
                event(new NotificationsChanged($some));
            }
        } catch (\Throwable $e) {
            // Try again in a minute, so pages do not get slow. The bell checks by itself until then
            Cache::put('reverb-down', true, 60);
            logger()->warning('Reverb could not be reached.', ['error' => $e::class]);
        }
    }

    private function deliver(iterable $users, Notice|Closure $notice, ?User $except): void
    {
        $told = [];

        foreach ($users as $user) {
            if (!$user instanceof User || $user->is($except) || isset($told[$user->id])) {
                continue;
            }

            $theirs = $notice instanceof Closure ? $notice($user) : $notice;

            if (!$theirs) {
                continue;
            }

            if (!$this->renew($user, $theirs)) {
                $user->notifyNow(new SiteNotification($theirs));
            }

            $told[$user->id] = $user->id;
        }

        $this->signal(array_values($told));
    }

    // Ten new registrations for one event are one notification, until it is read
    private function renew(User $user, Notice $notice): bool
    {
        $old = $notice->key ? $user->unreadNotifications()->where('data->key', $notice->key)->first() : null;

        return (bool) $old?->forceFill(['data' => $notice->toArray(), 'created_at' => now()])->save();
    }
}
