<?php

namespace App\Http\Services\Shared;

use App\Http\Services\Notifications\SiteNotifier;
use App\Models\User;
use Closure;
use Illuminate\Notifications\Notification;

// The hosting has Swoole, whose own defer() would be used without this line
use function Illuminate\Support\defer;

// Sends after the page loads. A failed email is logged and never undoes the save
class NotificationSender
{
    public function __construct(private SiteNotifier $site) {}

    public function send(iterable $users, Notification $notification, bool $always = false): void
    {
        // The bell first, because emails are slow. Only some emails belong there, see toSite()
        if (method_exists($notification, 'toSite')) {
            $this->site->tell($users, fn(User $user) => $notification->toSite($user), always: $always);
        }

        foreach ($users as $user) {
            $this->later(fn() => $user->notify(clone $notification), $always);
        }
    }

    public function later(Closure $send, bool $always = false): void
    {
        defer(function () use ($send) {
            try {
                $send();
            } catch (\Throwable $e) {
                report($e);
            }
        }, always: $always);
    }
}
