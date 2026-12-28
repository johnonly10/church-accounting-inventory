<?php

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\Support\World;

beforeEach(fn() => Mail::fake());

function googleReturns(string $email, ?string $name = 'Ana Cruz'): void
{
    $person = (new Laravel\Socialite\Two\User)->map(['id' => '1', 'name' => $name, 'email' => $email]);
    Socialite::shouldReceive('driver->user')->andReturn($person);
}

it('signs every role in, and its first page opens', function (string $role) {
    $user = World::user($role);

    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/');
    $this->assertAuthenticatedAs($user);
    $this->get(route($user->homeRoute()))->assertOk();
})->with(fn() => array_keys(User::getRoleOptions()));

it('refuses a wrong password, an unknown email and a list as a password', function () {
    $user = World::user();

    $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors();
    $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'password'])->assertSessionHasErrors();
    $this->post('/login', ['email' => $user->email, 'password' => ['password']])->assertSessionHasErrors('password');
    $this->post('/login', ['email' => "' OR 1=1 -- @x.com", 'password' => "' OR '1'='1"])->assertSessionHasErrors();
    $this->assertGuest();
});

it('waits after five wrong passwords, also for the right one', function () {
    $user = World::user();

    foreach (range(1, 5) as $try) {
        $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
    }

    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    expect(session('errors')->first())->toContain('Too many login attempts');
    $this->assertGuest();
});

it('signs out and starts a new session at each sign-in', function () {
    $user = World::user();
    $this->get('/login');
    $before = session()->getId();

    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    expect(session()->getId())->not->toBe($before);

    $this->post('/logout')->assertRedirect();
    $this->assertGuest();
    $this->get('/member/profiles')->assertRedirect('/login');
});

it('registers people only as members, whatever they send', function () {
    $this->post('/register', [
        'name' => 'Leo', 'email' => 'leo@example.com', 'password' => 'Secret123!', 'password_confirmation' => 'Secret123!', 'privacy' => 1,
        'roletype' => 'PASTOR', 'email_verified_at' => now()->toDateTimeString(), 'id' => 999999,
    ])->assertRedirect('/login');

    $user = User::firstWhere('email', 'leo@example.com');
    expect($user->roletype)->toBe('MEMBER')->and($user->email_verified_at)->toBeNull()->and($user->id)->not->toBe(999999)
        ->and(Hash::check('Secret123!', $user->password))->toBeTrue();
});

it('refuses a registration with an email that is used, or passwords that differ', function () {
    $user = World::user();
    $form = ['name' => 'Leo', 'email' => 'new@example.com', 'password' => 'Secret123!', 'password_confirmation' => 'Secret123!', 'privacy' => 1];

    $this->post('/register', ['email' => $user->email] + $form)->assertSessionHasErrors('email');
    $this->post('/register', ['password_confirmation' => 'Other123!'] + $form)->assertSessionHasErrors('password');
    $this->post('/register', array_diff_key($form, ['privacy' => 1]))->assertSessionHasErrors('privacy');
    $this->post('/register', ['password' => 'onlyletters', 'password_confirmation' => 'onlyletters'] + $form)->assertSessionHasErrors('password');
    $this->post('/register', ['password' => 'short', 'password_confirmation' => 'short'] + $form)->assertSessionHasErrors('password');
    expect(User::where('email', 'new@example.com')->exists())->toBeFalse();
});

it('resets a password with a link that works once', function () {
    Notification::fake();
    $user = World::user();
    $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');

    $token = null;
    Notification::assertSentTo($user, ResetPasswordNotification::class, function ($mail) use (&$token) {
        $token = $mail->token;

        return true;
    });

    $form = ['email' => $user->email, 'password' => 'Another123!', 'password_confirmation' => 'Another123!'];
    $this->get("/reset-password/{$token}?email={$user->email}")->assertOk();
    $this->post('/reset-password', ['token' => 'made-up'] + $form)->assertSessionHasErrors('email');
    $this->post('/reset-password', ['token' => $token] + $form)->assertRedirect('/login');
    expect(Hash::check('Another123!', $user->fresh()->password))->toBeTrue();
    $this->post('/reset-password', ['token' => $token] + $form)->assertSessionHasErrors('email');
});

it('refuses a reset link that is too old', function () {
    $user = World::user();
    $token = app('auth.password.broker')->createToken($user);
    $this->travel(config('auth.passwords.users.expire') + 1)->minutes();

    $this->post('/reset-password', ['token' => $token, 'email' => $user->email, 'password' => 'Another123!', 'password_confirmation' => 'Another123!'])
        ->assertSessionHasErrors('email');
    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

it('writes in the log when the reset email cannot be sent, and lets the member try again at once', function () {
    Exceptions::fake();
    Notification::shouldReceive('send')->twice()->andThrow(new TransportException('smtp secret details'));
    $user = World::user();

    foreach ([1, 2] as $try) {
        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHasNoErrors()->assertSessionHas('status');
    }

    Exceptions::assertReported(TransportException::class);
});

it('signs in with Google: a new member, and someone who already has an account', function () {
    googleReturns('ana@example.com');
    $this->get('/auth/google/callback?code=x')->assertRedirect('/');
    $ana = User::firstWhere('email', 'ana@example.com');
    $this->assertAuthenticatedAs($ana);
    expect($ana->roletype)->toBe('MEMBER')->and($ana->email_verified_at)->not->toBeNull();

    auth()->logout();
    $this->get('/auth/google/callback?code=x');
    $this->assertAuthenticatedAs($ana);
    expect(User::where('email', 'ana@example.com')->count())->toBe(1);
});

it('signs in with a Google account without a name', function () {
    googleReturns('noname@example.com', null);
    $this->get('/auth/google/callback?code=x');
    expect(User::firstWhere('email', 'noname@example.com')->name)->toBe('noname');
});

it('goes back to the sign-in page when Google fails, and writes why in the log', function () {
    Exceptions::fake();
    Socialite::shouldReceive('driver->user')->andThrow(new RuntimeException('Google is down'));

    $this->get('/auth/google/callback?code=x')->assertRedirect('/login')->assertSessionHasErrors('google');
    Exceptions::assertReported(RuntimeException::class);
    $this->assertGuest();
});

it('changes a password only with the current one, and signs out other devices', function () {
    $user = World::user();
    $form = ['password' => 'Another123!', 'password_confirmation' => 'Another123!'];

    $this->actingAs($user)->put('/member/password', ['current_password' => 'wrong'] + $form)->assertSessionHasErrors();
    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();

    // This session is another device: it was opened with the old password.
    $this->actingAs($user)->get('/member/profiles')->assertOk();
    User::find($user->id)->update(['password' => 'Another123!']);
    app('auth')->forgetGuards();
    $this->get('/member/profiles')->assertRedirect('/login');
});

it('stays signed in on the device where the password was changed', function () {
    $user = World::user();
    $this->post('/login', ['email' => $user->email, 'password' => 'password']);
    $this->get('/member/profiles')->assertOk();
    $this->put('/member/password', ['current_password' => 'password', 'password' => 'Another123!', 'password_confirmation' => 'Another123!'])
        ->assertSessionHasNoErrors();
    app('auth')->forgetGuards();
    $this->get('/member/profiles')->assertOk();
});

it('brings a parent from the home page to the page for children, also after signing in', function () {
    $children = route('member.posterity.index');
    $link = 'href="' . $children . '">Enroll Your Child';
    $user = World::user();

    expect(substr_count($this->get('/')->getContent(), $link))->toBe(2);
    $this->get($children)->assertRedirect(route('login'));
    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect($children);
    $this->get($children)->assertOk();

    $this->actingAs(World::user('STAFF'))->get('/')->assertDontSee($link, false);
});
