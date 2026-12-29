<?php

namespace App\Support;

use App\Models\User;

// One notification on the website. Keep private details out: the page behind the link shows them
final readonly class Notice
{
    // Each has an icon in components/notifications/icon.blade.php
    public const CATEGORIES = [
        'announcement' => 'Announcements',
        'account' => 'Account',
        'security' => 'Security',
        'ministry' => 'Ministry',
        'event' => 'Events',
        'message' => 'Messages',
        'finance' => 'Finance',
        'support' => 'IT support',
    ];

    /**
     * @param string $level info, success or warning
     * @param ?string $url a path of this website, made with route(..., absolute: false)
     * @param ?string $key an unread notification with the same key is renewed, not added again
     * @param bool $quiet only in the bell, because the page already tells about it
     */
    public function __construct(
        public string $category,
        public string $title,
        public string $message,
        public ?string $url = null,
        public ?string $key = null,
        public string $level = 'info',
        public bool $quiet = false,
    ) {}

    public function toArray(): array
    {
        return get_object_vars($this);
    }

    // Where people see what they do in their ministry
    public static function schedule(User $user): string
    {
        return $user->roletype === 'MEMBER'
            ? route('member.profiles.index', ['tab' => 'ministry'], false)
            : route($user->homeRoute(), absolute: false);
    }

    // Only pages of this website may be opened from a notification
    public static function isSafeUrl(mixed $url): bool
    {
        return is_string($url) && preg_match('#^/(?![/\\\\])[^\\\\\x00-\x1F]*$#', $url) === 1;
    }
}
