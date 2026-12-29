<?php

namespace App\Http\Services\Auth;

use App\Http\Services\Notifications\SiteNotifier;
use App\Http\Services\Security\AuditLogger;
use App\Http\Services\Shared\NotificationSender;
use App\Models\User;
use App\Support\Notice;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use RuntimeException;

class AccountService
{
    public function __construct(private AuditLogger $audit, private NotificationSender $sender, private SiteNotifier $notifier) {}

    // Anyone who registers is a member
    public function register(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'roletype' => 'MEMBER',
        ]);

        event(new Registered($user));
        $this->audit->log('consent.given', $user, ['version' => config('privacy.version')], $user);
        $this->welcome($user);

        return $user;
    }

    // The account for a Google sign-in, created as a member the first time
    public function findOrCreateFromGoogle($googleUser): User
    {
        if (($googleUser->user['email_verified'] ?? $googleUser->user['verified_email'] ?? true) === false) {
            throw new RuntimeException('Google did not check this email address.');
        }

        $user = User::firstWhere('email', $googleUser->getEmail());

        if ($user && !$user->hasVerifiedEmail()) {
            $this->giveToOwner($user);
        }

        if (!$user) {
            $user = new User([
                'name' => $googleUser->getName() ?: Str::before($googleUser->getEmail(), '@'),
                'email' => $googleUser->getEmail(),
                'password' => Hash::make(Str::random(24)),
                'roletype' => 'MEMBER',
            ]);
            // Google has already checked this email
            $user->forceFill(['email_verified_at' => now()])->save();
            $this->audit->log('account.registered', $user, ['with' => 'Google'], $user);
            $this->welcome($user);
        }

        return $user;
    }

    // Only on the website: the pastors asked not to get an email about new accounts
    private function welcome(User $user): void
    {
        $this->notifier->tell([$user], new Notice('account', 'Welcome to our church family!', 'We are so glad to have you with us. Here you can see your events, your ministry and our messages for you.',
            route('member.profiles.index', absolute: false), level: 'success', quiet: true));

        $this->notifier->tellPermission('accounts.notify', fn(User $admin) => new Notice('account', 'Someone made an account', "The newest member on the website is {$user->name}.",
            route($admin->roletype === 'PASTOR' ? 'pastor.users.index' : 'it.users.index', absolute: false), 'accounts.new'));
    }

    // The account was never confirmed, so someone else may know its password. Reset everything
    private function giveToOwner(User $user): void
    {
        $user->forceFill([
            'email_verified_at' => now(),
            'password' => Hash::make(Str::random(40)),
            'remember_token' => Str::random(60),
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        DB::table('sessions')->where('user_id', $user->id)->delete();
        $this->audit->log('account.google_linked', $user, [], $user);
        session()->flash('notice', 'Welcome back! To keep your account safe, its old password was removed. Sign in with Google, or choose a new password with "Forgot password".');
    }

    // Sent later, so the timing does not show whether the account exists
    public function sendResetLink(string $email): void
    {
        $this->sender->later(function () use ($email) {
            try {
                Password::sendResetLink(['email' => $email]);
            } catch (\Throwable $e) {
                // Without this the member has to wait a minute for an email that was never sent
                Password::deleteToken(User::firstWhere('email', $email));

                throw $e;
            }
        });
    }

    // Returns one of the Password status constants
    public function resetPassword(array $data): string
    {
        return Password::reset($data, function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
                // The link came by email, so the address is theirs
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            event(new PasswordReset($user));
        });
    }
}
