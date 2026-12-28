<?php

namespace App\Http\Services\Shared;

use App\Models\User;
use Closure;
use Illuminate\Notifications\Notification;

// Sends after the page loads. A failed email is logged and never undoes the save
class NotificationSender
{
    public function send(iterable $users, Notification $notification, bool $always = false): void
    {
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
