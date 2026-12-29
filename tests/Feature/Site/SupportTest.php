<?php

use App\Models\IT\SupportTicket;
use App\Models\IT\SupportTicketAttachment;
use App\Models\Security\AuditLog;
use App\Models\User;
use App\Notifications\IT\TicketNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\Support\World;

beforeEach(function () {
    Notification::fake();
    Storage::fake(SupportTicketAttachment::DISK);
    [$this->it, $this->leader, $this->staff] = [World::user('IT', ['name' => 'Ivy Tan']), World::user('LEADER', ['name' => 'Leo Cruz']), World::user('STAFF')];
    $this->form = ['subject' => 'Blank page', 'category' => 'error', 'priority' => 'high', 'affected_module' => 'events', 'description' => 'The events page is blank.'];
    // As IT, move a ticket to another status
    $this->move = fn(SupportTicket $ticket, string $status, ?string $remarks = null) => $this->actingAs($this->it)
        ->put("/it/tickets/{$ticket->id}/status", compact('status', 'remarks'));
});

it('takes IT to its dashboard and keeps the others out', function () {
    expect(route($this->it->homeRoute()))->toBe(route('it.dashboard'));
    $this->actingAs($this->it)->get('/it')->assertOk()->assertSee('IT Dashboard')->assertSee('System health')->assertSee('Recent activities');

    foreach (array_diff(array_keys(User::getRoleOptions()), ['IT']) as $role) {
        foreach (['', '/users', '/logins', '/activity', '/system', '/tickets'] as $page) {
            $this->actingAs(World::user($role))->get("/it{$page}")->assertForbidden();
        }
    }
});

it('follows the permissions and not only the role', function () {
    config(['permissions' => ['it.system' => []] + config('permissions')]);
    app()->getProvider(App\Providers\AppServiceProvider::class)->boot();

    $this->actingAs($this->it)->get('/it/system')->assertForbidden();
    $this->get('/it/users')->assertOk();
    $this->get('/it')->assertOk();
});

it('does not let IT into the work of the others', function () {
    foreach (['/pastor', '/pastor/users', '/staff', '/leader', '/music', '/ushering/applications', '/support/tickets'] as $page) {
        $this->actingAs($this->it)->get($page)->assertForbidden();
    }

    $this->put("/pastor/users/{$this->staff->id}", ['roletype' => 'PASTOR'])->assertForbidden();
    expect($this->staff->fresh()->roletype)->toBe('STAFF');
});

it('shows new accounts and never a password', function () {
    $new = World::user('MEMBER', ['name' => 'Nina New', 'email_verified_at' => null]);
    World::user('MEMBER', ['name' => 'Olga Old'])->forceFill(['created_at' => now()->subMonths(3)])->save();

    $this->actingAs($this->it)->get('/it/users')->assertOk()->assertSee($new->email)->assertSee('Email not confirmed')->assertDontSee($new->password);
    $this->get('/it/users?date_from=' . today()->subWeek()->toDateString())->assertSee('Nina New')->assertDontSee('Olga Old');
    $this->get('/it/users?status=confirmed')->assertDontSee('Nina New');
    $this->get('/it/users?search=Olga')->assertSee('Olga Old')->assertDontSee('Nina New');
});

it('writes down sign-ins, wrong passwords, lockouts and sign-outs', function () {
    $chrome = ['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0) Chrome/130.0'];
    $this->withHeaders($chrome)->post('/login', ['email' => $this->leader->email, 'password' => 'password']);
    $this->post('/logout');

    foreach (range(1, 6) as $try) {
        $this->post('/login', ['email' => $this->leader->email, 'password' => 'Wrong-Secret-9']);
    }

    expect(AuditLog::pluck('action'))->toContain('login', 'login.failed', 'login.locked', 'logout')
        ->and(AuditLog::get()->toJson())->not->toContain('Wrong-Secret-9');

    $this->actingAs($this->it)->get('/it/logins')->assertOk()->assertSee('Leo Cruz')->assertSee($this->leader->email)
        ->assertSee('Chrome on Windows')->assertSee('127.0.0.1')->assertSee('Failed')->assertSee('Blocked')->assertDontSee('Wrong-Secret-9');
    $table = fn(string $query) => Str::between($this->get("/it/logins?{$query}")->assertOk()->getContent(), '<tbody>', '</tbody>');
    expect($table('action=logout'))->toContain('Signed out')->not->toContain('Sign-in failed')
        ->and($table('date_to=' . today()->subDay()->toDateString()))->not->toContain('Leo Cruz');
});

it('lets leaders and admins send a ticket', function (string $role) {
    $user = World::user($role);
    $other = World::user('IT');
    $file = UploadedFile::fake()->image('../screen.png', 20, 20);

    $this->actingAs($user)->get('/support/tickets/create')->assertOk();
    $this->post('/support/tickets', $this->form + ['attachment' => $file, 'status' => 'closed', 'assigned_to' => $user->id, 'created_by' => $this->it->id])
        ->assertRedirect(route('support.tickets.show', $ticket = SupportTicket::sole()));

    expect($ticket->ticket_number)->toBe(sprintf('IT-%s-%05d', now()->year, $ticket->id))
        ->and($ticket->only(['status', 'created_by', 'assigned_to']))->toBe(['status' => 'open', 'created_by' => $user->id, 'assigned_to' => null])
        ->and($ticket->histories()->sole()->new_status)->toBe('open')
        ->and(AuditLog::where('action', 'ticket.created')->where('subject_id', $ticket->id)->exists())->toBeTrue();
    Storage::disk('local')->assertExists($ticket->attachments()->sole()->file_path);
    Notification::assertSentTo([$this->it, $other], TicketNotification::class, fn($mail) => $mail->event === 'created');
    Notification::assertNotSentTo($user, TicketNotification::class);
})->with(['LEADER', 'STAFF', 'PASTOR', 'MUSIC']);

it('does not take tickets from members and guests', function () {
    $this->post('/support/tickets', $this->form)->assertRedirect(route('login'));
    $this->actingAs(World::user())->post('/support/tickets', $this->form)->assertForbidden();
    $this->actingAs($this->it)->post('/support/tickets', $this->form)->assertForbidden();
    expect(SupportTicket::count())->toBe(0);
});

it('refuses wrong tickets and dangerous files', function () {
    $this->actingAs($this->leader)->post('/support/tickets', ['category' => 'x', 'priority' => 'x', 'affected_module' => 'x'])
        ->assertSessionHasErrors(['subject', 'category', 'priority', 'affected_module', 'description']);

    // Fake files say what their name says, so these are real ones
    $real = function (string $name, string $text) {
        file_put_contents($path = tempnam(sys_get_temp_dir(), 'tck'), $text);

        return new UploadedFile($path, $name, null, null, true);
    };
    $files = [
        UploadedFile::fake()->create('big.pdf', 6000, 'application/pdf'),
        $real('page.html', '<script>alert(1)</script>'),
        $real('photo.png', '<html><script>alert(1)</script></html>'),
        $real('drawing.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>'),
    ];

    foreach ($files as $file) {
        $this->post('/support/tickets', $this->form + ['attachment' => $file])->assertSessionHasErrors('attachment');
    }

    $this->post('/support/tickets', $this->form + ['attachment' => $real('run.php', '<?php echo 1;')]);
    expect(SupportTicket::count())->toBe(0)->and(Storage::disk('local')->allFiles())->toBe([]);
});

it('stops someone who sends too many tickets', function () {
    foreach (range(1, 10) as $try) {
        $this->actingAs($this->leader)->post('/support/tickets', $this->form);
    }

    $this->post('/support/tickets', $this->form);
    expect(SupportTicket::count())->toBe(10);
});

it('shows IT every ticket, with search and filters', function () {
    World::ticket($this->leader, ['subject' => 'Red page', 'priority' => 'low']);
    World::ticket($this->staff, ['subject' => 'Blue page', 'priority' => 'critical', 'status' => 'resolved']);
    World::ticket($this->staff, ['subject' => 'Green page', 'priority' => 'critical', 'assigned_to' => $this->it->id]);

    $this->actingAs($this->it)->get('/it/tickets')->assertSeeInOrder(['Green page', 'Blue page', 'Red page']);
    $this->get('/it/tickets?order=priority')->assertSeeInOrder(['Green page', 'Red page', 'Blue page']);
    $this->get('/it/tickets?order=oldest')->assertSeeInOrder(['Red page', 'Blue page', 'Green page']);
    $this->get('/it/tickets?status=resolved')->assertSee('Blue page')->assertDontSee('Red page');
    $this->get('/it/tickets?priority=low')->assertSee('Red page')->assertDontSee('Blue page');
    $this->get('/it/tickets?assigned=nobody')->assertSee('Red page')->assertDontSee('Green page');
    $this->get('/it/tickets?search=Leo')->assertSee('Red page')->assertDontSee('Blue page');
});

it('shows people only their own tickets', function () {
    $mine = World::ticket($this->leader, ['subject' => 'Mine']);
    $other = World::ticket($this->staff, ['subject' => 'Not mine']);
    $file = World::attachment($other);

    $this->actingAs($this->leader)->get('/support/tickets')->assertSee('Mine')->assertDontSee('Not mine');
    $this->get("/support/tickets/{$mine->id}")->assertOk();
    $this->get("/support/tickets/{$other->id}")->assertForbidden();
    $this->get("/it/tickets/{$mine->id}")->assertForbidden();
    $this->get("/support/attachments/{$file->id}")->assertForbidden();
    $this->post("/support/tickets/{$other->id}/messages", ['message' => 'Hi'])->assertForbidden();
    $this->put("/support/tickets/{$other->id}/status", ['status' => 'closed'])->assertForbidden();
    expect($other->messages()->count())->toBe(0);
});

it('gives a ticket to the one who takes it', function () {
    $ticket = World::ticket($this->leader);
    $this->actingAs($this->it)->put("/it/tickets/{$ticket->id}/accept")->assertSessionHas('success');

    expect($ticket->fresh()->only(['status', 'assigned_to']))->toBe(['status' => 'acknowledged', 'assigned_to' => $this->it->id]);
    Notification::assertSentTo($this->leader, TicketNotification::class, fn($mail) => $mail->event === 'acknowledged');

    $this->actingAs(World::user('IT'))->put("/it/tickets/{$ticket->id}/accept")->assertSessionHas('error');
    expect($ticket->fresh()->assigned_to)->toBe($this->it->id);
});

it('assigns only people from the IT team and changes the priority', function () {
    $ticket = World::ticket($this->leader);
    $other = World::user('IT', ['name' => 'Omar Uy']);
    $this->actingAs($this->it)->put("/it/tickets/{$ticket->id}", ['priority' => 'low', 'assigned_to' => $this->staff->id])->assertSessionHasErrors('assigned_to');
    $this->put("/it/tickets/{$ticket->id}", ['priority' => 'critical', 'assigned_to' => $other->id])->assertSessionHasNoErrors();

    expect($ticket->fresh()->only(['priority', 'assigned_to', 'status']))->toBe(['priority' => 'critical', 'assigned_to' => $other->id, 'status' => 'acknowledged'])
        ->and($ticket->histories()->sole()->remarks)->toBe('Assigned to Omar Uy. Priority changed from Medium to Critical.')
        ->and(AuditLog::pluck('action'))->toContain('ticket.assigned', 'ticket.priority', 'ticket.status');
    Notification::assertSentTo($other, TicketNotification::class, fn($mail) => $mail->event === 'assigned');
    $this->get("/it/tickets/{$ticket->id}")->assertOk()->assertSee('Omar Uy');
});

it('moves a ticket from open to closed and keeps the history', function () {
    $ticket = World::ticket($this->leader);
    ($this->move)($ticket, 'closed')->assertSessionHasErrors('status');
    ($this->move)($ticket, 'waiting')->assertSessionHasErrors('remarks');

    foreach (['acknowledged', 'in_progress', 'waiting', 'resolved'] as $status) {
        ($this->move)($ticket, $status, 'Note')->assertSessionHasNoErrors();
        Notification::assertSentTo($this->leader, TicketNotification::class, fn($mail) => $mail->event === $status);
    }

    expect($ticket->fresh()->resolved_at)->not->toBeNull();
    $this->actingAs($this->leader)->put("/support/tickets/{$ticket->id}/status", ['status' => 'closed'])->assertSessionHasNoErrors();
    expect($ticket->fresh()->closed_at)->not->toBeNull()
        ->and($ticket->histories()->orderBy('id')->pluck('new_status')->all())->toBe(['acknowledged', 'in_progress', 'waiting', 'resolved', 'closed'])
        ->and($ticket->histories()->latest('id')->first()->changed_by)->toBe($this->leader->id);
    Notification::assertSentTo($this->it, TicketNotification::class, fn($mail) => $mail->event === 'closed');

    ($this->move)($ticket, 'open');
    expect($ticket->fresh()->only(['status', 'resolved_at', 'closed_at']))->toBe(['status' => 'open', 'resolved_at' => null, 'closed_at' => null]);
});

it('does not let the reporter do the work of IT', function () {
    $ticket = World::ticket($this->leader);
    $this->actingAs($this->leader)->put("/support/tickets/{$ticket->id}/status", ['status' => 'resolved'])->assertSessionHasErrors('status');
    $this->put("/it/tickets/{$ticket->id}", ['priority' => 'critical'])->assertForbidden();
    $this->put("/it/tickets/{$ticket->id}/accept")->assertForbidden();
    expect($ticket->fresh()->status)->toBe('open');
});

it('shows replies to the reporter and hides internal notes', function () {
    $ticket = World::ticket($this->leader);
    $file = fn() => UploadedFile::fake()->image('secret-screen.png', 20, 20);
    $this->actingAs($this->it)->post("/it/tickets/{$ticket->id}/messages", ['message' => 'Please try again', 'visibility' => 'public']);
    Notification::assertSentToTimes($this->leader, TicketNotification::class, 1);
    $this->post("/it/tickets/{$ticket->id}/messages", ['message' => 'Server note', 'visibility' => 'internal', 'attachment' => $file()]);
    Notification::assertSentToTimes($this->leader, TicketNotification::class, 1);
    $this->get("/it/tickets/{$ticket->id}")->assertSee('Please try again')->assertSee('Server note')->assertSee('secret-screen.png');

    $attachment = SupportTicketAttachment::sole();
    $this->get("/it/attachments/{$attachment->id}")->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    $this->actingAs($this->leader)->get("/support/tickets/{$ticket->id}")->assertSee('Please try again')->assertDontSee('Server note')->assertDontSee('secret-screen.png');
    $this->get("/support/attachments/{$attachment->id}")->assertForbidden();
    $this->get('/profile/' . $this->leader->id);

    // A reporter cannot write one either
    $this->post("/support/tickets/{$ticket->id}/messages", ['message' => 'Thanks', 'visibility' => 'internal']);
    expect($ticket->messages()->latest('id')->first()->visibility)->toBe('public');
});

it('goes on when the reporter answers, and stops when the ticket is closed', function () {
    $ticket = World::ticket($this->leader, ['status' => 'waiting', 'assigned_to' => $this->it->id]);
    $this->actingAs($this->leader)->post("/support/tickets/{$ticket->id}/messages", ['message' => 'The events page'])->assertSessionHas('success');
    expect($ticket->fresh()->status)->toBe('in_progress');
    Notification::assertSentTo($this->it, TicketNotification::class, fn($mail) => $mail->event === 'reply');

    $ticket->forceFill(['status' => 'closed'])->save();
    $this->post("/support/tickets/{$ticket->id}/messages", ['message' => 'One more'])->assertForbidden();
    expect($ticket->messages()->count())->toBe(1);
});

it('writes a warm email for every step', function () {
    $ticket = World::ticket($this->leader, ['assigned_to' => $this->it->id]);

    foreach (['acknowledged', 'in_progress', 'waiting', 'resolved', 'closed', 'open', 'reply'] as $event) {
        $html = (string) (new TicketNotification($ticket, $event, 'A <b>note</b>'))->toMail($this->leader)->render();
        expect($html)->toContain("/support/tickets/{$ticket->id}")->toContain('Leo')->not->toContain('<b>note</b>');
    }

    foreach (['created', 'assigned', 'reply', 'closed', 'open'] as $event) {
        expect((string) (new TicketNotification($ticket, $event))->toMail($this->it)->render())->toContain("/it/tickets/{$ticket->id}");
    }
});

it('shows errors of the log without personal details', function () {
    $folder = storage_path('framework/testing/log-' . uniqid());
    File::ensureDirectoryExists("{$folder}/logs");
    File::ensureDirectoryExists("{$folder}/app");
    $views = config('view.compiled');
    app()->useStoragePath($folder);
    File::put("{$folder}/logs/laravel.log", implode("\n", [
        '[2026-01-02 03:04:05] local.INFO: Nothing to see {"route":"home"}',
        '[2026-01-02 03:04:06] local.ERROR: SQLSTATE[23000]: insert into users values (ana@example.com, hunter2) {"reference":"REF123","route":"login"}',
        '#0 /home/u1/domains/site/vendor/laravel/x.php(12): run()',
        '[2026-01-02 03:04:07] local.ERROR: Cannot open /home/u1/domains/site/app/Secret.php for ana@example.com password=hunter2 {"route":"events.index"}',
    ]));

    $this->actingAs($this->it)->get('/it/system')->assertOk()->assertSeeInOrder(['Secret.php', 'Database error 23000'])->assertSee('REF123')->assertSee('events.index')
        ->assertDontSee('hunter2')->assertDontSee('ana@example.com')->assertDontSee('/home/u1')->assertDontSee('Nothing to see');
    File::deleteDirectory($folder);
});

it('lets a pastor make an IT account', function () {
    $this->actingAs(World::user('PASTOR'))->get('/pastor/users/create')->assertOk()->assertSee('value="IT"', false);
    $this->artisan('user:role', ['email' => $this->staff->email, 'role' => 'IT'])->assertSuccessful();
    expect($this->staff->fresh()->roletype)->toBe('IT');
});

it('fills the IT pages with sample data, once and without emails', function () {
    $this->seed([Database\Seeders\UserSeeder::class, Database\Seeders\ITSeeder::class]);
    $counts = fn() => [SupportTicket::count(), AuditLog::where('ip_address', '192.0.2.10')->count()];
    expect($counts())->toBe([6, 12]);
    $this->seed(Database\Seeders\ITSeeder::class);
    expect($counts())->toBe([6, 12])
        ->and(AuditLog::get()->every(fn($log) => $log->isIntact()))->toBeTrue();
    Notification::assertNothingSent();

    $this->actingAs(User::firstWhere('email', 'it@example.com'))->get('/it')->assertOk()->assertSee('Sign-in failed');
    $this->get('/it/tickets')->assertOk()->assertSee('The finance report opens slowly');

    foreach (SupportTicket::all() as $ticket) {
        $this->get("/it/tickets/{$ticket->id}")->assertOk()->assertSee($ticket->subject);
    }
});
