<?php

namespace App\Http\Services\Shared;

use App\Models\User;
use Closure;
use Illuminate\Notifications\Notification;

/**
 * Sends notifications after the page has loaded, so nobody waits for the mail server.
 * A failed email is written to the log and never undoes what was saved.
 */
class NotificationSender
{
    /**
     * @param  iterable<User>  $users
     */
    public function send(iterable $users, Notification $notification, bool $always = false): void
    {
        foreach ($users as $user) {
            $this->later(fn() => $user->notify(clone $notification), $always);
        }
    }

    /**
     * @param  bool  $always  also when the page itself failed, for warnings about that failure
     */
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
