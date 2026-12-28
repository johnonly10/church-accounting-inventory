<?php

namespace App\Http\Services\Security;

use App\Http\Services\Shared\NotificationSender;
use App\Models\User;
use App\Notifications\Security\NewDeviceNotification;
use App\Notifications\Security\SecurityAlertNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;

/**
 * Emails the pastors when something needs a look. The emails only say what kind of thing happened;
 * the details stay behind the sign-in. Limits keep a bot from filling their inbox.
 */
class SecurityAlertService
{
    public function __construct(private NotificationSender $sender) {}

    /**
     * @param  string  $key  the same key is emailed once in an hour
     */
    public function raise(string $key, string $message): void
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

            $notification = new SecurityAlertNotification($message);

            if ($settings['emails']) {
                $this->sender->later(fn() => Notification::route('mail', $settings['emails'])->notify($notification), always: true);

                return;
            }

            $this->sender->send(User::where('roletype', 'PASTOR')->get(), $notification, always: true);
        } catch (\Throwable $e) {
            // Never report() here: this is called while an error is being reported.
            logger()->warning('A security alert could not be sent.', ['error' => $e::class]);
        }
    }

    /**
     * Counts something in the last fifteen minutes and raises an alert when there is too much of it.
     */
    public function count(string $key, int $limit, string $message): void
    {
        Cache::add($counter = 'alert-count:' . sha1($key), 0, now()->addMinutes(15));

        if (Cache::increment($counter) >= $limit) {
            $this->raise($key, $message);
        }
    }

    public function newDevice(User $user, string $device): void
    {
        $this->sender->send([$user], new NewDeviceNotification($device, now()));
    }
}
