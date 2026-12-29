<?php

namespace App\Http\Services\Security;

use App\Http\Services\Notifications\SiteNotifier;
use App\Http\Services\Shared\NotificationSender;
use App\Models\User;
use App\Notifications\Security\NewDeviceNotification;
use App\Notifications\Security\SecurityAlertNotification;
use App\Support\Notice;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

// Warns the IT team by email, and them and the pastors on the website. Limited, so a bot cannot fill their inbox
class SecurityAlertService
{
    public function __construct(private NotificationSender $sender, private SiteNotifier $notifier) {}

    // $page: a page of the IT team, then only they are told. Without it the activity log opens
    public function raise(string $key, string $message, ?string $page = null): void
    {
        $settings = config('security.alerts');

        try {
            if (!Cache::add('alert:' . sha1($key), true, now()->addMinutes($settings['pause_minutes']))) {
                return;
            }

            Cache::add($day = 'alerts:' . today()->toDateString(), 0, now()->addDay());

            if (Cache::increment($day) > $settings['daily_limit']) {
                return;
            }

            $this->notifier->tellPermission('security.notify', fn(User $user) => $page && $user->roletype !== 'IT' ? null : new Notice(
                'security', 'Please have a look', $user->roletype === 'IT' ? $message : "{$message} The IT team can see more in the activity log.",
                $user->roletype === 'IT' ? route($page ?? 'it.activity.index', absolute: false) : null, 'alert.' . sha1($key), 'warning',
            ), always: true);

            $notification = new SecurityAlertNotification($message);

            if ($settings['emails']) {
                $this->sender->later(fn() => Notification::route('mail', $settings['emails'])->notify($notification), always: true);

                return;
            }

            // Without an IT account the pastors get it, so it always reaches someone
            $team = User::where('roletype', 'IT')->get();
            $this->sender->send($team->isEmpty() ? User::where('roletype', 'PASTOR')->get() : $team, $notification, always: true);
        } catch (\Throwable $e) {
            // Never report() here: this is called while an error is being reported
            logger()->warning('A security alert could not be sent.', ['error' => $e::class]);
        }
    }

    // Counts something in the last fifteen minutes and raises an alert when there is too much of it
    public function count(string $key, int $limit, string $message): void
    {
        Cache::add($counter = 'alert-count:' . sha1($key), 0, now()->addMinutes(15));

        if (Cache::increment($counter) >= $limit) {
            $this->raise($key, $message);
        }
    }

    public function newDevice(User $user, string $device): void
    {
        $this->notifier->tell([$user], new Notice('security', 'A new sign-in to your account', "{$device}, " . now()->format('F j, g:i A') . '. If this was not you, please change your password right away and tell a pastor.', level: 'warning'));

        // Members only see it on the website
        if ($user->worksInOffice()) {
            $this->sender->send([$user], new NewDeviceNotification($device, now()));
        }
    }
}
