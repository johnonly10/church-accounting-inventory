<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

// Tells the open pages of these people to look again. It says nothing else, so nothing private is broadcast
class NotificationsChanged implements ShouldBroadcastNow
{
    // Pusher and Reverb accept this many channels at once
    public const LIMIT = 100;

    /** @param array<int> $userIds */
    public function __construct(public array $userIds) {}

    public function broadcastOn(): array
    {
        return array_map(fn(int $id) => new PrivateChannel("App.Models.User.{$id}"), array_values($this->userIds));
    }

    public function broadcastAs(): string
    {
        return 'notifications.changed';
    }

    public function broadcastWith(): array
    {
        // When many people get it, their pages do not all ask in the same second
        return ['many' => count($this->userIds) > 20];
    }
}
