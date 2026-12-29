<?php

use App\Events\NotificationsChanged;
use App\Http\Services\Notifications\ReminderService;
use App\Http\Services\Notifications\SiteNotifier;
use App\Http\Services\Privacy\PersonalDataService;
use App\Http\Services\Security\SecurityAlertService;
use App\Models\Leader\Contact;
use App\Models\Posterity\PosterityAttendance;
use App\Models\Shared\MinistryApplication;
use App\Models\Shared\MinistryOpening;
use App\Models\Staff\Category;
use App\Models\Staff\Expense;
use App\Models\Staff\Ministry;
use App\Models\User;
use App\Support\Notice;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Tests\Support\World;

beforeEach(function () {
    $this->users = collect(User::getRoleOptions())->map(fn($label, $role) => World::user($role, ['name' => "{$label} Person"]));
    // The titles in the bell of someone, the newest first
    $this->bell = fn(string|User $who) => (is_string($who) ? $this->users[$who] : $who)->notifications()->get()->pluck('data.title')->all();
    // Everyone who has a notification that contains these words
    $this->told = fn(string $words) => User::all()->filter(fn($user) => $user->notifications()->get()->contains(fn($n) => str_contains($n->data['title'], $words)))->pluck('roletype')->sort()->values()->all();
    $this->clear = fn() => DB::table('notifications')->delete();
});

it('shows every role its own bell, list and history', function () {
    foreach ($this->users as $role => $user) {
        World::notify($user, ['title' => "Only for {$role}"]);
        $this->actingAs($user);

        $this->get('/notifications')->assertOk()->assertSee("Only for {$role}")->assertSee('Mark all as read');
        $this->getJson('/notifications/latest')->assertOk()->assertJsonPath('unread', 1)->assertJsonPath('items.0.title', "Only for {$role}")->assertJsonCount(1, 'items');
        $this->get(route($user->homeRoute()))->assertOk()->assertSee('data-bell', false)->assertSee('Notifications, 1 unread');
    }
});

it('asks guests to sign in', function () {
    $this->get('/notifications')->assertRedirect('/login');
    $this->getJson('/notifications/latest')->assertUnauthorized();
    $this->get('/')->assertOk()->assertDontSee('data-bell', false);
});

it('never lets someone reach the notifications of someone else', function () {
    $notice = World::notify($this->users['PASTOR'], ['title' => 'Private matter']);
    $this->actingAs($this->users['MEMBER']);

    $this->get("/notifications/{$notice->id}/open")->assertNotFound();
    $this->put("/notifications/{$notice->id}")->assertNotFound();
    $this->delete("/notifications/{$notice->id}")->assertNotFound();
    $this->put('/notifications/read-all');
    $this->delete('/notifications/read');
    $this->get('/notifications')->assertDontSee('Private matter');

    expect($notice->fresh()->read_at)->toBeNull();
});

it('marks as read, opens the page, and deletes', function () {
    $member = $this->users['MEMBER'];
    [$one, $two, $three] = [World::notify($member, ['title' => 'One']), World::notify($member, ['title' => 'Two']), World::notify($member, ['title' => 'Three'])];
    $this->actingAs($member);

    $this->get("/notifications/{$one->id}/open")->assertRedirect('/events');
    expect($one->fresh()->read())->toBeTrue()->and($member->unreadNotifications()->count())->toBe(2);

    $this->put("/notifications/{$one->id}", ['read' => 0])->assertRedirect();
    expect($one->fresh()->unread())->toBeTrue();

    $this->deleteJson("/notifications/{$two->id}")->assertOk()->assertJsonPath('unread', 2);
    $this->putJson('/notifications/read-all')->assertOk()->assertJsonPath('unread', 0);

    $new = World::notify($member, ['title' => 'New']);
    $this->delete('/notifications/read')->assertRedirect();
    expect($member->notifications()->pluck('id')->all())->toBe([$new->id]);
});

it('only opens pages of this website', function (?string $url, bool $safe) {
    expect(Notice::isSafeUrl($url))->toBe($safe);

    $notice = World::notify($this->users['MEMBER'], ['url' => $url]);
    $this->actingAs($this->users['MEMBER'])->get("/notifications/{$notice->id}/open")->assertRedirect($safe ? $url : '/notifications');
})->with([
    ['/events', true], ['/member/profiles?tab=ministry', true], ['https://evil.example', false], ['//evil.example', false], ['/\\evil.example', false],
    ['javascript:alert(1)', false], ["/a\r\nLocation: https://evil.example", false], [null, false],
]);

it('filters, searches and pages the history', function () {
    $member = $this->users['MEMBER'];
    World::notify($member, ['title' => 'Choir practice', 'category' => 'ministry']);
    World::notify($member, ['title' => 'Family Day', 'category' => 'event', 'message' => 'Bring a snack'])->markAsRead();
    $this->actingAs($member);

    $this->get('/notifications?category=ministry')->assertSee('Choir practice')->assertDontSee('Family Day');
    $this->get('/notifications?show=read')->assertSee('Family Day')->assertDontSee('Choir practice');
    $this->get('/notifications?show=unread')->assertSee('Choir practice')->assertDontSee('Family Day');
    $this->get('/notifications?search=SNACK')->assertSee('Family Day')->assertDontSee('Choir practice');
    $this->get('/notifications?search=nothing-like-this')->assertSee('Nothing found');

    foreach (range(1, 20) as $number) {
        World::notify($member, ['title' => "Number {$number}"]);
    }

    $this->get('/notifications')->assertSee('page=2', false)->assertSee('22 notifications');
});

it('shows text as text', function () {
    World::notify($this->users['MEMBER'], ['title' => '<script>alert("x")</script>', 'message' => '<img src=x onerror=alert(1)>']);

    $this->actingAs($this->users['MEMBER'])->get('/notifications')->assertDontSee('<script>alert("x")</script>', false)->assertDontSee('<img src=x', false);
});

it('welcomes a new member and tells the pastors and IT, without an email to them', function () {
    $this->post('/register', ['name' => 'Nina New', 'email' => 'nina@example.com', 'password' => 'Secret123!', 'password_confirmation' => 'Secret123!', 'privacy' => 1])->assertRedirect('/login');
    $nina = User::firstWhere('email', 'nina@example.com');

    expect(($this->bell)($nina))->toBe(['Welcome to our church family!'])
        ->and(($this->told)('Someone made an account'))->toBe(['IT', 'PASTOR'])
        ->and(collect(app('mailer')->getSymfonyTransport()->messages())->flatMap(fn($mail) => $mail->getOriginalMessage()->getTo())->map->getAddress()->unique()->values()->all())->toBe(['nina@example.com']);

    $this->actingAs($nina)->get(Illuminate\Support\Facades\URL::temporarySignedRoute('verification.verify', now()->addDay(), ['id' => $nina->id, 'hash' => hash('sha256', $nina->email)], absolute: false));
    expect(($this->bell)($nina))->toContain('Your email address is confirmed');
});

it('tells people about their password, their role and their details', function () {
    $member = $this->users['MEMBER'];
    $this->post('/forgot-password', ['email' => $member->email]);
    expect(($this->bell)($member))->toBe(['A new password was asked for']);

    $this->actingAs($member)->put('/member/password', ['current_password' => 'password', 'password' => 'NewSecret123!', 'password_confirmation' => 'NewSecret123!'])->assertSessionHasNoErrors();
    expect(($this->bell)($member))->toContain('Your password was changed');

    ($this->clear)();
    $this->flushSession();
    $this->actingAs($this->users['PASTOR'])->put("/pastor/users/{$member->id}", ['name' => 'Another Name', 'email' => $member->email, 'roletype' => 'MUSIC', 'current_password' => 'password'])->assertSessionHasNoErrors();
    expect(($this->bell)($member))->toBe(['Your role was changed'])
        // The other admins learn that someone new has access
        ->and(($this->told)('Please have a look'))->toBe(['IT', 'PASTOR']);
});

it('tells IT and the pastors about problems, once', function () {
    app(SecurityAlertService::class)->raise('same', 'Something is strange.');
    app(SecurityAlertService::class)->raise('same', 'Something is strange.');
    app(SecurityAlertService::class)->raise('private', 'A new request.', 'it.privacy-requests.index');
    app(Illuminate\Support\Defer\DeferredCallbackCollection::class)->invoke();

    // Pastors know about problems, but the pages to look at them belong to IT
    $links = fn($role) => $this->users[$role]->notifications()->get()->pluck('data.url')->sort()->values()->all();
    expect($links('IT'))->toBe(['/it/activity', '/it/privacy-requests'])->and($links('PASTOR'))->toBe([null]);
});

it('follows a ministry application from start to end', function () {
    $music = Ministry::forRole('MUSIC');
    MinistryOpening::updateOrCreate(['ministry_id' => $music->id], ['is_open' => true, 'slots' => 2]);
    $second = World::user('MUSIC');
    $member = $this->users['MEMBER'];
    $apply = fn() => $this->actingAs($member)->post('/member/ministry-application', ['ministry_id' => $music->id, 'part' => 'Drums', 'contact_number' => '0917', 'reason' => 'I love music', 'experience' => 'Some'])->assertSessionHasNoErrors();

    $apply();
    expect(($this->bell)($member))->toBe(["Your application to {$music->name} was sent"])->and(($this->told)('New application'))->toBe(['MUSIC', 'MUSIC']);

    $this->delete('/member/ministry-application');
    expect(($this->bell)('MUSIC'))->toBe(['Application cancelled']);

    $this->travel(1)->minutes();
    $apply();
    $application = MinistryApplication::latest('id')->first();
    $this->actingAs($this->users['MUSIC'])->put("/music/applications/{$application->id}/interview", [
        'interview_type' => 'interview', 'interview_at' => now()->addDays(4)->format('Y-m-d\TH:i'), 'interview_place' => 'Office', 'interviewer_id' => $this->users['MUSIC']->id,
    ])->assertSessionHasNoErrors();
    expect(($this->bell)($member)[0])->toBe("Interview for {$music->name}");

    $this->put("/music/applications/{$application->id}/accept", ['reply' => 'Welcome'])->assertSessionHasNoErrors();
    // One line for one application, always with the latest news
    expect(($this->bell)($member))->toHaveCount(2)->and(($this->bell)($member)[0])->toBe("Welcome to {$music->name}!")
        ->and(($this->bell)($second)[0])->toBe('Application: Accepted')
        // The admin who did it is not told, and other ministries know nothing
        ->and(($this->bell)('MUSIC'))->not->toContain('Application: Accepted')
        ->and(($this->bell)('DANCE'))->toBe([]);
});

it('tells members and leaders about events', function () {
    $day = fn(int $days, string $time) => now()->addDays($days)->format('Y-m-d') . "T{$time}";
    $form = ['name' => 'Picnic', 'short_description' => 'Short', 'description' => 'Long', 'start_at' => $day(9, '10:00'), 'ends_at' => $day(9, '12:00'), 'location' => 'Park'];
    [$leader, $member] = [$this->users['LEADER'], $this->users['MEMBER']];

    $this->actingAs($leader)->post('/leader/events', $form + ['image_path' => UploadedFile::fake()->image('a.jpg', 30, 30)])->assertSessionHasNoErrors();
    $event = App\Models\Leader\Event::firstWhere('name', 'Picnic');
    // Everyone except the leader who made it
    expect(($this->told)('New event: Picnic'))->toHaveCount($this->users->count() - 1)->not->toContain('LEADER');

    ($this->clear)();
    $this->actingAs($member)->post("/events/{$event->slug}/join");
    $this->actingAs(World::user())->post("/events/{$event->slug}/join");
    expect(($this->bell)($member))->toBe(['You joined Picnic'])->and(($this->bell)('LEADER'))->toBe(['Registrations for Picnic'])
        ->and($leader->notifications()->first()->data['message'])->toContain('2 people are coming');

    $this->delete("/events/{$event->slug}/join");
    expect($leader->notifications()->first()->data['message'])->toContain('cannot come anymore. 1 person is');

    ($this->clear)();
    $this->actingAs($leader)->put("/leader/events/{$event->id}", ['name' => 'Picnic', 'description' => 'Other words'] + $form)->assertSessionHasNoErrors();
    expect(($this->bell)($member))->toBe([]);
    $this->put("/leader/events/{$event->id}", ['location' => 'Beach'] + $form)->assertSessionHasNoErrors();
    expect(($this->told)('New time or place: Picnic'))->toBe(['MEMBER']);

    $this->patch("/leader/events/{$event->id}/archive");
    expect(($this->bell)($member))->toBe(['Cancelled: Picnic']);
});

it('reminds people once, a day before', function () {
    $event = World::event(['name' => 'Tomorrow', 'start_at' => now()->addHours(20), 'ends_at' => now()->addHours(22)]);
    World::event(['name' => 'Far away'])->members()->attach($this->users['MEMBER']);
    $event->members()->attach($this->users['MEMBER']);

    expect(app(ReminderService::class)->send())->toBe(1)->and(app(ReminderService::class)->send())->toBe(0)
        ->and(($this->bell)('MEMBER'))->toBe(['Coming soon: Tomorrow']);
    $this->artisan('notifications:remind')->assertSuccessful();
});

it('tells only the finance staff about money, and never the amounts', function () {
    $other = World::user('STAFF');
    $category = Category::create(['name' => 'Supplies', 'code' => '601', 'type' => 'expenses']);
    $this->actingAs($this->users['STAFF'])->post('/staff/expenses', ['name' => 'Secret gift', 'amount' => '98765.40', 'category_id' => $category->id, 'date' => now()->toDateString(), 'paid' => 'cash'])->assertSessionHasNoErrors();

    $texts = DB::table('notifications')->pluck('data')->join(' ');
    expect(($this->told)('New expense'))->toBe(['STAFF'])->and(($this->bell)($other))->toBe(['New expense'])->and(($this->bell)('STAFF'))->toBe([])
        ->and($texts)->not->toContain('98765')->not->toContain('Secret gift');

    $this->patch('/staff/expense/' . Expense::first()->id . '/archive');
    expect(($this->bell)($other))->toContain('Removed expense');

    // Seeders and commands stay quiet
    auth()->logout();
    ($this->clear)();
    Expense::create(['category_id' => $category->id, 'name' => 'Paper', 'amount' => 1, 'date' => today(), 'paid' => 'cash']);
    app(Illuminate\Support\Defer\DeferredCallbackCollection::class)->invoke();
    expect(DB::table('notifications')->count())->toBe(0);
});

it('tells about messages, tickets and answers', function () {
    $member = $this->users['MEMBER'];
    $this->actingAs($member)->post('/contact', ['message' => 'My private question']);
    expect(($this->told)('A new message'))->toBe(['LEADER'])->and(DB::table('notifications')->pluck('data')->join(' '))->not->toContain('private question');

    $this->actingAs($this->users['LEADER'])->post('/leader/contacts/send-reply/' . Contact::first()->id, ['reply_message' => 'Thank you for writing to us.']);
    expect(($this->bell)($member))->toBe(['We answered your message']);

    ($this->clear)();
    $this->post('/support/tickets', ['subject' => 'Blank page', 'category' => 'error', 'priority' => 'high', 'affected_module' => 'events', 'description' => 'Blank'])->assertSessionHasNoErrors();
    expect(($this->told)('A new support ticket'))->toBe(['IT']);
    $ticket = App\Models\IT\SupportTicket::first();
    $this->actingAs($this->users['IT'])->put("/it/tickets/{$ticket->id}/status", ['status' => 'resolved', 'remarks' => 'Fixed']);
    expect(($this->bell)('LEADER'))->toContain('Your ticket is resolved')
        ->and($this->users['LEADER']->notifications()->first()->data['url'])->toBe("/support/tickets/{$ticket->id}");
});

it('keeps the names of children out of the bell', function () {
    $world = new World;
    $w = World::make();
    ($this->clear)();
    $attendance = PosterityAttendance::with('registration.participant.guardian')->first();
    app(App\Http\Services\Posterity\PosterityNotificationService::class)->tell($attendance);
    app(Illuminate\Support\Defer\DeferredCallbackCollection::class)->invoke();
    $child = $attendance->registration->participant;

    expect($child->guardian->notifications()->count())->toBe(1)
        ->and(json_encode($child->guardian->notifications()->first()->data))->not->toContain($child->name);
});

it('sends announcements to the chosen group only', function () {
    $music = Ministry::forRole('MUSIC');
    $singer = World::user('MEMBER', ['ministry_id' => $music->id]);
    $send = fn(string $audience) => $this->post('/announcements', ['title' => "To {$audience}", 'message' => 'Hello', 'audience' => $audience]);

    $this->actingAs($this->users['PASTOR'])->get('/announcements/create')->assertOk()->assertSee($music->name);
    $send("ministry-{$music->id}")->assertSessionHas('success', 'Announcement sent to 2 people');
    expect(($this->told)('To ministry'))->toBe(['MEMBER', 'MUSIC'])->and(($this->bell)('MEMBER'))->toBe([])->and(($this->bell)($singer))->toHaveCount(1);

    $send('all');
    expect(($this->told)('To all'))->toHaveCount($this->users->count())->not->toContain('PASTOR');
    $send('office');
    expect(($this->told)('To office'))->not->toContain('MEMBER');
    $send('nobody')->assertSessionHasErrors('audience');

    foreach ($this->users->except(['PASTOR', 'LEADER']) as $user) {
        $this->actingAs($user)->get('/announcements/create')->assertForbidden();
        $send('all')->assertForbidden();
    }
});

it('keeps one line for the same news until it is read', function () {
    $tell = fn(string $text) => app(SiteNotifier::class)->tellNow([$this->users['MEMBER'], $this->users['MEMBER']], new Notice('event', 'News', $text, key: 'same'));
    $tell('first');
    $tell('second');
    expect($this->users['MEMBER']->notifications()->count())->toBe(1)->and($this->users['MEMBER']->notifications()->first()->data['message'])->toBe('second');

    $this->users['MEMBER']->unreadNotifications->markAsRead();
    $tell('third');
    expect($this->users['MEMBER']->notifications()->count())->toBe(2);
});

it('broadcasts a signal to private channels, and nothing else', function () {
    config(['broadcasting.default' => 'reverb']);
    Event::fake([NotificationsChanged::class]);
    app(SiteNotifier::class)->tellNow([$this->users['STAFF'], $this->users['MEMBER']], new Notice('finance', 'Secret title', 'Secret text'));

    Event::assertDispatchedTimes(NotificationsChanged::class, 1);
    Event::assertDispatched(NotificationsChanged::class, function ($event) {
        return array_map(fn($channel) => $channel->name, $event->broadcastOn()) === ["private-App.Models.User.{$this->users['STAFF']->id}", "private-App.Models.User.{$this->users['MEMBER']->id}"]
            && $event->broadcastWith() === ['many' => false];
    });

    // Other tabs and devices follow
    $this->actingAs($this->users['MEMBER'])->putJson('/notifications/read-all');
    Event::assertDispatchedTimes(NotificationsChanged::class, 2);
});

it('only lets people listen to their own channel', function () {
    config(['broadcasting.default' => 'reverb', 'broadcasting.connections.reverb' => ['key' => 'k', 'secret' => 's', 'app_id' => '1'] + config('broadcasting.connections.reverb')]);
    Broadcast::purge();
    require base_path('routes/channels.php');
    $ask = fn($id) => $this->postJson('/broadcasting/auth', ['socket_id' => '1234.5678', 'channel_name' => "private-App.Models.User.{$id}"]);

    $ask($this->users['MEMBER']->id)->assertForbidden();
    $this->actingAs($this->users['MEMBER']);
    $ask($this->users['MEMBER']->id)->assertOk()->assertJsonStructure(['auth']);
    $ask($this->users['PASTOR']->id)->assertForbidden();
    $ask($this->users['MEMBER']->id . 'x')->assertForbidden();
});

it('works on when Reverb is down', function () {
    config(['broadcasting.default' => 'reverb', 'broadcasting.connections.reverb.key' => 'public-key', 'broadcasting.connections.reverb.secret' => 'very-secret', 'broadcasting.connections.reverb.app_id' => '1',
        'broadcasting.connections.reverb.options' => ['host' => '127.0.0.1', 'port' => 9, 'scheme' => 'http', 'useTLS' => false],
        'broadcasting.connections.reverb.browser' => ['host' => 'ws.example.com', 'port' => 443, 'scheme' => 'https']]);
    Broadcast::purge();
    $member = $this->users['MEMBER'];
    app(SiteNotifier::class)->tellNow([$member], new Notice('account', 'Saved anyway', 'Text'));

    expect(($this->bell)($member))->toBe(['Saved anyway'])->and(Cache::has('reverb-down'))->toBeTrue();

    // The page gets the public key and may connect. The secret stays on the server
    $page = $this->actingAs($member)->get('/member/profiles')->assertOk()->assertSee('public-key')->assertDontSee('very-secret');
    expect($page->headers->get('Content-Security-Policy') ?? '')->toContain('wss://ws.example.com:443');
});

it('exports, cleans up and deletes notifications with the account', function () {
    $member = $this->users['MEMBER'];
    World::notify($member)->forceFill(['created_at' => now()->subYear()])->save();
    expect(app(PersonalDataService::class)->export($member)['notifications'])->toHaveCount(1);

    config(['privacy.retention_days.notifications' => 90]);
    $this->artisan('privacy:retention --delete');
    expect($member->notifications()->count())->toBe(0);

    World::notify($member);
    app(PersonalDataService::class)->erase($member);
    expect(DB::table('notifications')->where('notifiable_id', $member->id)->count())->toBe(0);
});

it('uses one pop-up library for messages and questions', function () {
    $this->post('/login', ['email' => $this->users['MEMBER']->email, 'password' => 'password'])->assertSessionHas('toast', 'Welcome, Member Person!');
    $this->get('/member/profiles')->assertSee('id="flash"', false)->assertSee('Welcome, Member Person!')->assertSee('data-confirm="Log out?"', false);
    $this->post('/logout')->assertRedirect('/login')->assertSessionHas('toast');

    $files = collect([resource_path('views'), resource_path('js')])->flatMap(fn($folder) => Illuminate\Support\Facades\File::allFiles($folder));
    foreach ($files as $file) {
        expect(preg_match('/(?<![\w.$-])(alert|confirm|prompt)\(|bootstrap\.(Toast|Modal|Alert)|data-bs-toggle="modal"/', $file->getContents()))->toBe(0, $file->getRelativePathname());
    }
});
