<?php

use App\Http\Services\Privacy\PersonalDataService;
use App\Http\Services\Security\BackupService;
use App\Models\Leader\Contact;
use App\Models\Posterity\PosterityParticipant;
use App\Models\Privacy\PrivacyRequest;
use App\Models\Security\AuditLog;
use App\Models\Shared\MinistryApplication;
use App\Models\User;
use App\Notifications\Privacy\ConfirmPrivacyRequestNotification;
use App\Notifications\Privacy\PrivacyRequestReceivedNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Tests\Support\World;

beforeEach(function () {
    Notification::fake();
    $this->world = World::make();
});

it('keeps health notes, emergency contacts and phone numbers encrypted', function () {
    $this->world->child->update(['medical_notes' => 'Allergic to peanuts']);
    $row = DB::table('posterity_participants')->find($this->world->child->id);
    expect($row->medical_notes)->not->toContain('peanuts')->and($row->emergency_number)->not->toContain('0917')
        ->and($this->world->child->fresh()->medical_notes)->toBe('Allergic to peanuts');

    expect(DB::table('ministry_applications')->where('contact_number', '0917')->exists())->toBeFalse()
        ->and(MinistryApplication::first()->contact_number)->toBe('0917');

    // Text from before the migration can still be read
    DB::table('posterity_participants')->where('id', $this->world->child->id)->update(['medical_notes' => 'Old text']);
    expect($this->world->child->fresh()->medical_notes)->toBe('Old text');
});

it('converts the old text when the migration runs, and back', function () {
    $migration = require database_path('migrations/2026_12_28_100002_encrypt_sensitive_details.php');
    $convert = fn(string $way) => (fn() => $this->convert($way === 'up'
        ? fn($value) => $this->read($value) === null ? Illuminate\Support\Facades\Crypt::encryptString($value) : $value
        : fn($value) => $this->read($value) ?? $value))->call($migration);
    $raw = fn() => DB::table('posterity_participants')->find($this->world->child->id);

    $convert('down');
    expect($raw()->emergency_number)->toBe('0917')->and($raw()->medical_notes)->toBeNull();
    $convert('up');
    $convert('up');
    expect($raw()->emergency_number)->not->toBe('0917')->and($this->world->child->fresh()->emergency_number)->toBe('0917');
});

it('keeps medical notes only with permission', function () {
    $url = "/member/posterity/children/{$this->world->child->id}";
    $form = ['name' => 'Mia', 'birthdate' => '2018-01-01', 'emergency_contact' => 'Mama', 'emergency_number' => '1', 'medical_notes' => 'Asthma'];

    $this->actingAs($this->world->users['MEMBER'])->put($url, $form)->assertSessionHasErrors('health_consent');
    $this->put($url, ['medical_notes' => ''] + $form)->assertSessionHasNoErrors();
    $this->put($url, $form + ['health_consent' => 1])->assertSessionHasNoErrors();
    expect(AuditLog::where('action', 'consent.given')->where('subject_type', 'PosterityParticipant')->count())->toBe(1);
});

it('opens the legal pages, without notes for the church, and keeps the old addresses', function () {
    foreach (['privacy-policy', 'terms-and-conditions', 'cookie-policy', 'copyright', 'community-guidelines', 'data-privacy-requests'] as $page) {
        $this->get("/{$page}")->assertOk()->assertDontSee('Draft.')->assertDontSee('To be confirmed');
    }

    $this->get('/privacy-policy')->assertSee('Hostinger')->assertDontSee('How long we keep it');
    $this->get('/privacy')->assertRedirect('/privacy-policy');
    $this->get('/terms')->assertRedirect('/terms-and-conditions');
});

it('takes a request of a guest only after the email is confirmed', function () {
    $form = ['type' => 'access', 'name' => 'Ana', 'email' => 'ana@example.com', 'details' => 'Please show me my data.'];
    $this->post('/data-privacy-requests', $form)->assertRedirect();
    $request = PrivacyRequest::latest('id')->first();
    expect($request->status)->toBe('unconfirmed')->and(DB::table('privacy_requests')->find($request->id)->details)->not->toContain('show me');
    Notification::assertSentOnDemand(ConfirmPrivacyRequestNotification::class);

    $this->actingAs($this->world->users['IT'])->get('/it/privacy-requests')->assertOk()->assertDontSee($request->reference);

    $this->get("/data-privacy-requests/confirm/{$request->reference}")->assertForbidden();
    $link = parse_url(ConfirmPrivacyRequestNotification::link($request));
    $this->get("{$link['path']}?{$link['query']}")->assertRedirect();
    $this->get("{$link['path']}?{$link['query']}")->assertRedirect();
    expect($request->fresh()->status)->toBe('new');
    Notification::assertSentOnDemandTimes(PrivacyRequestReceivedNotification::class, 1);
    $this->get('/it/privacy-requests')->assertSee($request->reference);
});

it('uses the account of a signed-in person, never a typed email', function () {
    $member = $this->world->users['MEMBER'];
    $this->actingAs($member)->post('/data-privacy-requests', ['type' => 'erasure', 'name' => 'Boss', 'email' => 'boss@example.com', 'details' => 'Please delete everything.']);
    $request = PrivacyRequest::latest('id')->first();
    expect($request->email)->toBe($member->email)->and($request->status)->toBe('new');

    $this->flushSession();
    $this->actingAs(World::user())->get('/data-privacy-requests')->assertDontSee($request->reference);
});

it('limits how often the form can be sent, and the emails to one address', function () {
    $form = fn() => ['type' => 'other', 'name' => 'A', 'email' => 'victim@example.com', 'details' => 'Many many messages'];

    foreach (range(1, 6) as $number) {
        $this->withServerVariables(['REMOTE_ADDR' => "10.1.1.{$number}"])->post('/data-privacy-requests', $form());
    }

    Notification::assertSentOnDemandTimes(ConfirmPrivacyRequestNotification::class, 3);
    $before = PrivacyRequest::count();
    foreach (range(1, 8) as $number) {
        $this->withServerVariables(['REMOTE_ADDR' => '10.2.2.2'])->post('/data-privacy-requests', $form());
    }
    expect(PrivacyRequest::count() - $before)->toBe(5);
});

it('lets only IT read privacy requests and the activity log', function () {
    foreach (array_diff(array_keys(User::getRoleOptions()), ['IT']) as $role) {
        $this->actingAs($this->world->users[$role]);
        foreach (['/it/activity', '/it/privacy-requests', "/it/privacy-requests/{$this->world->privacyRequest->id}/edit"] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    $this->actingAs($this->world->users['PASTOR'])->get('/pastor')->assertOk()->assertDontSee('Privacy Requests')->assertDontSee('Activity Log');
    $this->get('/pastor/activity')->assertNotFound();
    $this->get('/pastor/privacy-requests')->assertNotFound();
    $this->actingAs($this->world->users['IT'])->get('/it')->assertOk()->assertSee('Privacy Requests')->assertSee('Activity Logs');
});

it('exports everything about a member and nothing about others', function () {
    $member = $this->world->users['MEMBER'];
    Contact::create(['name' => $member->name, 'email' => $member->email, 'message' => 'My own message']);
    $json = json_encode(app(PersonalDataService::class)->export($member));

    expect($json)->toContain('My own message')->toContain('Mia')->toContain('0917')
        ->not->toContain('guest@example.com')->not->toContain($member->password)->not->toContain('two_factor_secret');
});

it('erases a member, but not an office account or finance records', function () {
    $member = $this->world->users['MEMBER'];
    $money = DB::table('revenues')->count();

    $this->artisan('privacy:erase', ['email' => $member->email])->assertSuccessful();
    expect(User::find($member->id))->not->toBeNull();
    $this->artisan('privacy:erase', ['email' => $this->world->users['STAFF']->email, '--yes' => true])->assertFailed();
    expect(User::find($this->world->users['STAFF']->id))->not->toBeNull();

    $this->artisan('privacy:erase', ['email' => $member->email, '--yes' => true])->assertSuccessful();
    expect(User::find($member->id))->toBeNull()->and(PosterityParticipant::where('guardian_id', $member->id)->exists())->toBeFalse()
        ->and(DB::table('revenues')->count())->toBe($money)->and(AuditLog::where('action', 'privacy.erased')->exists())->toBeTrue();
});

it('refuses to erase someone whose lessons would disappear too', function () {
    $author = User::find(DB::table('pepsols')->value('created_by'));
    $author->update(['roletype' => 'MEMBER']);
    $this->artisan('privacy:erase', ['email' => $author->email, '--yes' => true])->assertFailed();
    expect(DB::table('pepsols')->exists())->toBeTrue();
});

it('deletes old records only when the church decided how long they stay', function () {
    DB::table('contacts')->update(['created_at' => now()->subYears(10)]);
    DB::table('audit_logs')->update(['created_at' => now()->subYears(10)]);
    $logs = AuditLog::count();
    $this->artisan('privacy:retention', ['--delete' => true])->assertSuccessful();
    expect(Contact::count())->toBe(1)->and(AuditLog::count())->toBe($logs);

    config(['privacy.retention_days.contacts' => 365]);
    $this->artisan('privacy:retention')->assertSuccessful();
    expect(Contact::count())->toBe(1);
    $this->artisan('privacy:retention', ['--delete' => true])->assertSuccessful();
    expect(Contact::count())->toBe(0)->and(AuditLog::where('action', 'retention.deleted')->exists())->toBeTrue();
});

it('writes who did what, without what was typed', function () {
    $pastor = $this->world->users['PASTOR'];
    $member = $this->world->users['MEMBER'];
    $this->actingAs($pastor)->put("/pastor/users/{$member->id}", ['name' => 'Secret Name', 'email' => $member->email, 'roletype' => 'STAFF', 'current_password' => 'password']);
    $this->actingAs($this->world->users['POSTERITY'])->get("/posterity/participants/{$this->world->child->id}")->assertOk();
    $this->actingAs($this->world->users['STAFF'])->get('/staff/finance-report/pdf')->assertOk();
    $this->put("/music/applications/{$this->world->applicationMUSIC->id}/decline")->assertForbidden();
    $this->actingAs($this->world->users['MUSIC'])->put("/music/applications/{$this->world->applicationMUSIC->id}/decline", ['reply' => 'Private words']);

    $role = AuditLog::where('action', 'role.changed')->latest('id')->first();
    expect($role->user_id)->toBe($pastor->id)->and($role->subject_id)->toBe($member->id)->and($role->details)->toBe(['from' => 'MEMBER', 'to' => 'STAFF']);

    foreach (['viewed', 'exported', 'access.denied', 'application.decided'] as $action) {
        expect(AuditLog::where('action', $action)->exists())->toBeTrue($action);
    }

    $all = DB::table('audit_logs')->get()->toJson();
    expect($all)->not->toContain('Secret Name')->not->toContain('Private words')->not->toContain('password"');
});

it('does not let the site change the audit log, and notices a change in the database', function () {
    $log = AuditLog::first();
    expect(fn() => $log->update(['action' => 'login']))->toThrow(LogicException::class)->and(fn() => $log->delete())->toThrow(LogicException::class);
    $this->artisan('audit:verify')->assertSuccessful();

    DB::table('audit_logs')->where('id', $log->id)->update(['user_id' => 424242]);
    $this->artisan('audit:verify')->assertFailed();
});

it('sends the security headers on every kind of page', function () {
    $member = $this->world->users['MEMBER'];

    foreach (['/' => null, '/login' => null, '/no-such-page' => null, '/member/profiles' => $member] as $url => $user) {
        $user && $this->actingAs($user);
        $response = $this->get('https://localhost' . $url);
        $response->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeader('Referrer-Policy');
        expect($response->headers->get('Content-Security-Policy'))->toContain("default-src 'self'", "frame-ancestors 'self'", "object-src 'none'")
            ->and($response->headers->get('Strict-Transport-Security'))->toBe('max-age=31536000');
    }

    expect($response->headers->get('Cache-Control'))->toContain('no-store');
    $this->get('http://localhost/')->assertHeaderMissing('Strict-Transport-Security');
});

it('refuses scripts and programs in every form with a file', function (string $name, string $content) {
    $path = tempnam(sys_get_temp_dir(), 'up');
    file_put_contents($path, $content);
    $user = $this->world->users['MEMBER'];
    $this->actingAs($user)->put("/member/profiles/{$user->id}", ['name' => 'Changed', 'profile_image' => new UploadedFile($path, $name, null, null, true)])
        ->assertSessionHasErrors('profile_image');
    expect($user->fresh()->name)->not->toBe('Changed')->and(AuditLog::where('action', 'upload.refused')->count())->toBe(1);
})->with([
    'php' => ['a.php', '<?php echo 1;'], 'hidden ending' => ['photo.php.jpg', 'x'], 'php inside a jpg' => ['photo.jpg', "<?php system('x');"], 'phtml' => ['a.PHTML', 'x'], 'program' => ['a.exe', 'MZ'],
]);

it('makes an encrypted backup that restores the same data, and refuses a damaged one', function () {
    $folder = storage_path('framework/testing/backups');
    File::deleteDirectory($folder);
    config(['security.backup.path' => $folder, 'security.backup.key' => BackupService::newKey()]);
    $copy = 'claude_restore_' . getmypid() . '_test';
    config(['database.connections.root' => config('database.connections.mysql')]);
    $root = DB::connection('root');

    $this->artisan('backup:run')->assertSuccessful();
    $file = File::glob("{$folder}/*.ewmc")[0];
    expect(file_get_contents($file))->not->toContain('CREATE TABLE');

    try {
        $root->statement("CREATE DATABASE {$copy}");
        $this->artisan('backup:restore', ['file' => $file, '--database' => $copy])->assertSuccessful();
        $tables = fn(string $name) => collect($root->select("SHOW TABLES FROM {$name}"))->map(fn($row) => array_values((array) $row)[0])->all();
        $live = config('database.connections.mysql.database');
        expect($tables($copy))->toBe($tables($live))
            ->and($root->table("{$copy}.migrations")->orderBy('id')->get()->toArray())->toEqual($root->table("{$live}.migrations")->orderBy('id')->get()->toArray());
    } finally {
        $root->statement("DROP DATABASE IF EXISTS {$copy}");
    }

    $bytes = file_get_contents($file);
    $bytes[strlen($bytes) - 30] = $bytes[strlen($bytes) - 30] === 'a' ? 'b' : 'a';
    file_put_contents("{$folder}/bad", $bytes);
    $this->artisan('backup:restore', ['file' => "{$folder}/bad", '--check' => true])->assertFailed();
    config(['security.backup.key' => BackupService::newKey()]);
    $this->artisan('backup:restore', ['file' => $file, '--check' => true])->assertFailed();
    File::deleteDirectory($folder);
});
