<?php

use App\Models\Security\AuditLog;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\Security\NewDeviceNotification;
use App\Notifications\Security\SecurityAlertNotification;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Facades\Socialite;
use PragmaRX\Google2FA\Google2FA;
use Tests\Support\World;

beforeEach(fn() => Notification::fake());

// An account with two-step sign-in, and its secret
function protectedUser(string $role = 'STAFF'): array
{
    $user = World::user($role);
    $secret = (new Google2FA)->generateSecretKey();
    $user->forceFill([
        'two_factor_secret' => Crypt::encrypt($secret), 'two_factor_confirmed_at' => now(),
        'two_factor_recovery_codes' => Crypt::encrypt(json_encode(['aaaaaaaaaa-bbbbbbbbbb', 'cccccccccc-dddddddddd'])),
    ])->save();

    return [$user, $secret];
}

function googleSays(string $email, array $raw = []): void
{
    Socialite::shouldReceive('driver->user')->andReturn((new Laravel\Socialite\Two\User)->setRaw($raw)->map(['id' => '1', 'name' => 'Ana', 'email' => $email]));
}

it('signs in only after the second step', function () {
    [$user, $secret] = protectedUser();

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/two-factor');
    $this->assertGuest();
    $this->get('/staff')->assertRedirect('/login');
    $this->get('/two-factor')->assertOk();
    $this->post('/two-factor', ['code' => '000000'])->assertSessionHasErrors('code');
    $this->assertGuest();

    $code = (new Google2FA)->getCurrentOtp($secret);
    $this->post('/two-factor', ['code' => $code])->assertRedirect();
    $this->assertAuthenticatedAs($user);

    // The same code does not work a second time
    $this->post('/logout');
    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    $this->post('/two-factor', ['code' => $code])->assertSessionHasErrors('code');
    $this->assertGuest();
});

it('asks for the second step after Google too', function () {
    [$user] = protectedUser();
    googleSays($user->email);

    $this->get('/auth/google/callback?code=x')->assertRedirect('/two-factor');
    $this->assertGuest();
});

it('accepts each recovery code once', function () {
    [$user] = protectedUser();

    foreach ([true, false] as $works) {
        $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $this->post('/two-factor', ['code' => 'aaaaaaaaaa-bbbbbbbbbb']);
        expect(Auth::check())->toBe($works);
        $works && $this->post('/logout');
    }
});

it('stops guessing codes, and forgets a sign-in that waits too long', function () {
    [$user, $secret] = protectedUser();
    $this->post('/login', ['email' => $user->email, 'password' => 'password']);

    foreach (range(1, 5) as $try) {
        $this->post('/two-factor', ['code' => '000000']);
    }

    $this->post('/two-factor', ['code' => (new Google2FA)->getCurrentOtp($secret)])->assertSessionHasErrors('code');
    $this->assertGuest();
    $this->travel(11)->minutes();
    $this->post('/two-factor', ['code' => (new Google2FA)->getCurrentOtp($secret)])->assertRedirect('/login');
    $this->assertGuest();
});

it('turns two-step sign-in on with a password and a code, and shows the recovery codes once', function () {
    $user = World::user('PASTOR');
    $this->actingAs($user)->post('/security/two-factor', ['confirm_password' => 'wrong'])->assertSessionHasErrorsIn('confirm', 'confirm_password');
    expect($user->fresh()->two_factor_secret)->toBeNull();

    $this->post('/security/two-factor', ['confirm_password' => 'password'])->assertRedirect('/security');
    $this->get('/security')->assertOk()->assertSee('<svg', false);
    expect($user->fresh()->hasEnabledTwoFactorAuthentication())->toBeFalse();

    $this->post('/security/two-factor/confirm', ['code' => '000000']);
    expect($user->fresh()->hasEnabledTwoFactorAuthentication())->toBeFalse();

    $secret = Crypt::decrypt($user->fresh()->two_factor_secret);
    $this->post('/security/two-factor/confirm', ['code' => (new Google2FA)->getCurrentOtp($secret)])->assertRedirect('/security');
    $code = $user->fresh()->recoveryCodes()[0];
    expect($user->fresh()->hasEnabledTwoFactorAuthentication())->toBeTrue();
    $this->get('/security')->assertSee($code);
    $this->get('/security')->assertDontSee($code)->assertDontSee($secret);

    $this->post('/security/two-factor/disable', ['confirm_password' => 'wrong']);
    expect($user->fresh()->hasEnabledTwoFactorAuthentication())->toBeTrue();
});

it('keeps roles that need two-step sign-in out of the office until it is on', function () {
    config(['security.two_factor.required_roles' => ['PASTOR']]);
    $pastor = World::user('PASTOR');

    $this->actingAs($pastor)->get('/pastor/users')->assertRedirect('/security');
    $this->get('/security')->assertOk();
    $this->actingAs(World::user('STAFF'))->get('/staff')->assertOk();

    [$ready] = protectedUser('PASTOR');
    $this->actingAs($ready)->get('/pastor/users')->assertOk();
    $this->post('/security/two-factor/disable', ['confirm_password' => 'password']);
    expect($ready->fresh()->hasEnabledTwoFactorAuthentication())->toBeTrue();
});

it('can be reset from the command line when someone lost the phone', function () {
    [$user] = protectedUser();
    $this->artisan('user:reset-two-factor', ['email' => $user->email])->assertSuccessful();
    expect($user->fresh()->hasEnabledTwoFactorAuthentication())->toBeFalse();
});

it('does not remember office accounts on a device, but remembers members', function () {
    foreach (['STAFF' => false, 'MEMBER' => true] as $role => $remembered) {
        $user = World::user($role);
        $response = $this->post('/login', ['email' => $user->email, 'password' => 'password', 'remember' => 1]);
        $cookies = collect($response->headers->getCookies())->filter(fn($cookie) => str_starts_with($cookie->getName(), 'remember_'));
        expect($cookies->isNotEmpty())->toBe($remembered);
        $this->post('/logout');
    }
});

it('gives an account made with someone else\'s email to its owner', function () {
    // An attacker registers first and knows the password
    $this->post('/register', ['name' => 'X', 'email' => 'owner@example.com', 'password' => 'Attacker1!', 'password_confirmation' => 'Attacker1!', 'privacy' => 1]);
    googleSays('owner@example.com');
    $this->get('/auth/google/callback?code=x')->assertRedirect('/');
    $this->post('/logout');

    $this->post('/login', ['email' => 'owner@example.com', 'password' => 'Attacker1!'])->assertSessionHasErrors();
    $this->assertGuest();
    expect(AuditLog::where('action', 'account.google_linked')->exists())->toBeTrue();
});

it('keeps the password of a member who confirmed the address', function () {
    $user = World::user();
    googleSays($user->email);
    $this->get('/auth/google/callback?code=x');
    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

it('refuses a Google address that Google did not check', function () {
    $user = World::user();
    googleSays($user->email, ['email_verified' => false]);
    $this->get('/auth/google/callback?code=x')->assertRedirect('/login');
    $this->assertGuest();
});

it('answers the same for every address on forgot password', function () {
    $user = World::user();
    $known = $this->post('/forgot-password', ['email' => $user->email]);
    $first = session('status');
    $unknown = $this->post('/forgot-password', ['email' => 'nobody@example.com']);

    expect(session('status'))->toBe($first)->and($unknown->status())->toBe($known->status());
    Notification::assertSentTo($user, ResetPasswordNotification::class);
});

it('puts the church address in email links on the live site, whatever host the request had', function () {
    $this->app['env'] = 'production';
    config(['church.website' => 'https://church.example']);
    $user = World::user();
    $this->app['url']->forceRootUrl('https://evil.example');

    expect((new ResetPasswordNotification('t'))->toMail($user)->actionUrl)->toStartWith('https://church.example/reset-password/t')
        ->and(VerifyEmailNotification::link($user))->toStartWith('https://church.example/email/verify/');
});

it('checks the email address of members before they write, and keeps what they typed', function () {
    $user = World::user('MEMBER', ['email_verified_at' => null]);
    $this->actingAs($user)->from('/contact')->post('/contact', ['message' => 'Hello there'])->assertRedirect('/contact')->assertSessionHas('notice');
    expect(App\Models\Leader\Contact::count())->toBe(0)->and(session()->getOldInput('message'))->toBe('Hello there');
    Notification::assertSentToTimes($user, VerifyEmailNotification::class, 1);

    $link = parse_url(VerifyEmailNotification::link($user));
    $this->get($link['path'] . '?' . str_replace('signature=', 'signature=0', $link['query']))->assertForbidden();
    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
    $this->get("{$link['path']}?{$link['query']}")->assertRedirect();
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();

    $this->actingAs($user->fresh())->post('/contact', ['message' => 'Hello there']);
    expect(App\Models\Leader\Contact::count())->toBe(1);
});

it('does not confirm an address with the link of an older address', function () {
    $user = World::user('MEMBER', ['email_verified_at' => null]);
    $link = parse_url(VerifyEmailNotification::link($user));
    $user->update(['email' => 'other@example.com']);
    $this->get("{$link['path']}?{$link['query']}")->assertForbidden();
});

it('asks a pastor for the own password before giving rights or changing an email', function () {
    $pastor = World::user('PASTOR');
    $member = World::user();
    $form = ['name' => 'Ana', 'email' => $member->email, 'roletype' => 'PASTOR'];

    $this->actingAs($pastor)->put("/pastor/users/{$member->id}", $form)->assertSessionHasErrors('current_password');
    $this->put("/pastor/users/{$member->id}", ['current_password' => 'wrong'] + $form)->assertSessionHasErrors('current_password');
    $this->put("/pastor/users/{$member->id}", ['roletype' => 'MEMBER', 'email' => 'x@example.com'] + $form)->assertSessionHasErrors('current_password');
    expect($member->fresh()->roletype)->toBe('MEMBER');

    $this->put("/pastor/users/{$member->id}", ['roletype' => 'MEMBER'] + $form)->assertSessionHasNoErrors();
    $this->put("/pastor/users/{$member->id}", ['current_password' => 'password'] + $form)->assertSessionHasNoErrors();
    expect($member->fresh()->roletype)->toBe('PASTOR')->and($member->fresh()->email_verified_at)->not->toBeNull();

    $new = ['name' => 'N', 'email' => 'n@example.com', 'roletype' => 'STAFF', 'password' => 'Secret123!', 'password_confirmation' => 'Secret123!'];
    $this->post('/pastor/users', $new)->assertSessionHasErrors('current_password');
    expect(User::where('email', 'n@example.com')->exists())->toBeFalse();
});

it('warns the pastors of many wrong passwords once, without naming anyone', function () {
    $pastor = World::user('PASTOR');
    $victim = World::user('STAFF');

    foreach (range(1, 30) as $try) {
        $this->withServerVariables(['REMOTE_ADDR' => "10.0.0.{$try}"])->post('/login', ['email' => $victim->email, 'password' => "wrong{$try}"]);
    }

    $warnings = Notification::sent($pastor, SecurityAlertNotification::class, fn($notification) => str_contains($notification->message, 'wrong passwords'));
    expect($warnings)->toHaveCount(1);
    Notification::assertSentTo($pastor, SecurityAlertNotification::class, function ($notification) use ($pastor, $victim) {
        $text = implode(' ', $notification->toMail($pastor)->introLines);

        return !str_contains($text, $victim->email) && !str_contains($text, '10.0.0');
    });
});

it('never sends more alerts in a day than the limit', function () {
    $pastor = World::user('PASTOR');
    config(['security.alerts.daily_limit' => 3]);
    $alerts = app(App\Http\Services\Security\SecurityAlertService::class);
    Illuminate\Support\Facades\Route::get('/alerts-test', function () use ($alerts) {
        foreach (range(1, 10) as $number) {
            $alerts->raise("test{$number}", 'Test');
        }
    })->middleware('web');
    $this->get('/alerts-test');
    Notification::assertSentToTimes($pastor, SecurityAlertNotification::class, 3);
});

it('tells office people about a sign-in from a new device', function () {
    $user = World::user('STAFF');
    $login = function (string $agent) use ($user) {
        $this->withHeader('User-Agent', $agent)->post('/login', ['email' => $user->email, 'password' => 'password']);
        $this->post('/logout');
    };

    $login('Mozilla/5.0 (Windows NT 10.0) Chrome/140 Safari/537');
    $login('Mozilla/5.0 (Windows NT 10.0) Chrome/141 Safari/537');
    Notification::assertNotSentTo($user, NewDeviceNotification::class);
    $login('Mozilla/5.0 (iPhone; CPU iPhone OS 19) Version/19 Safari/604');
    Notification::assertSentToTimes($user, NewDeviceNotification::class, 1);
});

it('writes a new account in the activity log without an email to the pastors', function () {
    Notification::fake();
    $pastor = World::user('PASTOR');
    $member = World::user();
    $staff = World::user('STAFF');

    foreach ([$member, $staff] as $user) {
        expect(AuditLog::where('action', 'created')->where('subject_type', 'User')->where('subject_id', $user->id)->exists())->toBeTrue();
    }

    $this->get('/');
    Notification::assertNothingSentTo($pastor);
});

it('emails security alerts to the IT team when there is one', function () {
    Notification::fake();
    [$pastor, $it] = [World::user('PASTOR'), World::user('IT')];

    app(App\Http\Services\Security\SecurityAlertService::class)->raise('it-first', 'Something is strange.');
    app(Illuminate\Support\Defer\DeferredCallbackCollection::class)->invoke();

    Notification::assertSentTo($it, SecurityAlertNotification::class);
    Notification::assertNotSentTo($pastor, SecurityAlertNotification::class);
});
