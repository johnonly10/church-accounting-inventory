<?php

use App\Http\Services\Guest\EventService;
use App\Models\Leader\Event;
use App\Models\Staff\Category;
use App\Support\FriendlyError;
use Illuminate\Database\QueryException;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Monolog\Handler\TestHandler;
use Tests\Support\World;

beforeEach(function () {
    config(['app.debug' => false]);
    $this->log = new TestHandler;
    Log::getLogger()->pushHandler($this->log);
});

it('has a page in our own style for every error', function (int $status) {
    Route::get('/test-error', fn() => abort($status, 'C:\secret\path'));

    $this->get('/test-error')->assertStatus($status)
        ->assertSee(FriendlyError::for($status)['message'])
        ->assertSee(in_array($status, [401, 419]) ? 'Log in' : 'Go to the home page')
        ->assertDontSee('secret');
})->with([400, 401, 403, 404, 405, 409, 413, 419, 422, 429, 500, 502, 503, 504]);

it('shows no error page of the framework for a wrong address or method', function () {
    $this->get('/no-such-page')->assertNotFound()->assertSee('The page you are looking for could not be found.');
    $this->get('/wp-login.php')->assertNotFound();
    $this->delete('/about')->assertStatus(405)->assertSee('This page cannot be opened this way.');
    $this->get('/events/no-such-event')->assertNotFound()->assertDontSee('App\Models', false);
    $this->actingAs(World::user())->get('/staff')->assertForbidden()->assertSee(FriendlyError::for(403)['message']);
});

it('hides what went wrong, and writes it in the log with a reference', function () {
    Route::middleware('web')->get('/test-crash', fn() => throw new RuntimeException('password=hunter2'))->name('test.crash');

    $page = $this->get('/test-crash')->assertStatus(500)->assertSee('An unexpected error occurred')->assertDontSee('hunter2')->getContent();
    preg_match('/Reference: <strong>(\w{8})</', $page, $match);

    $record = collect($this->log->getRecords())->firstWhere('message', 'password=hunter2');
    expect($record->extra['reference'])->toBe($match[1])->and($record->context['route'])->toBe('test.crash')->and($record->context['method'])->toBe('GET');
});

it('answers scripts in JSON, without names of classes or tables', function () {
    Route::middleware('web')->get('/test-crash', fn() => throw new RuntimeException('secret'));
    Route::get('/test-missing', fn() => Event::findOrFail(99999));

    $this->getJson('/test-crash')->assertStatus(500)->assertJsonPath('message', 'An unexpected error occurred. Our team has been notified.')->assertJsonStructure(['reference']);
    $this->getJson('/test-missing')->assertNotFound()->assertExactJson(['message' => FriendlyError::for(404)['message']]);
    $this->getJson('/member/profiles')->assertUnauthorized()->assertExactJson(['message' => 'Your session has expired. Please log in again.']);
});

it('keeps saved values of a database error out of the log and the page', function () {
    Route::middleware('web')->get('/test-sql', fn() => DB::insert('insert into no_such_table (email) values (?)', ['private@example.com']));

    $this->get('/test-sql')->assertStatus(500)->assertDontSee('no_such_table');
    $log = collect($this->log->getRecords())->map(fn($record) => $record->message . $record->context['exception'])->implode(' ');
    expect($log)->toContain('no_such_table')->not->toContain('private@example.com');
});

it('says the service is not available when the database is gone', function () {
    Route::get('/test-down', function () {
        config(['database.connections.gone' => ['host' => '127.0.0.1', 'port' => 1] + config('database.connections.mysql')]);
        DB::connection('gone')->select('select 1');
    });

    $this->get('/test-down')->assertStatus(503)->assertSee('This service is temporarily unavailable.');
    $this->getJson('/test-down')->assertStatus(503)->assertJsonPath('message', 'This service is temporarily unavailable. Please try again later.');
    expect($this->log->hasErrorRecords())->toBeTrue();
});

it('sends an expired form back with what was typed, but never the password', function () {
    Route::middleware('web')->post('/test-expired', fn() => throw new TokenMismatchException);
    $typed = ['message' => 'A long message', 'password' => 'hunter2'];

    $this->actingAs(World::user())->from('/contact')->post('/test-expired', $typed)
        ->assertRedirect('/contact')->assertSessionHas('notice')->assertSessionHasInput('message', 'A long message');
    expect(session()->getOldInput())->not->toHaveKey('password');
    $this->get('/contact')->assertOk()->assertSee('This page was open for too long');
    $this->postJson('/test-expired')->assertStatus(419)->assertExactJson(['message' => 'Your session has expired. Please log in again.']);
});

it('asks to log in again when the session is over', function () {
    Route::middleware('web')->post('/test-expired', fn() => throw new TokenMismatchException);

    $this->followingRedirects()->from('/contact')->post('/test-expired')->assertOk()->assertSee('Your session has expired. Please log in again.');
});

it('sends the same thing only once', function () {
    $save = fn() => Category::create(['name' => 'Same', 'code' => 'SAME', 'type' => 'expenses']);
    Route::middleware('web')->post('/test-twice', $save);

    // The second one passed the form check before the first was saved.
    $this->actingAs(World::user('STAFF'))->from('/staff/categories')->post('/test-twice');
    $this->post('/test-twice')->assertRedirect('/staff/categories')->assertSessionHas('notice', 'This request has already been submitted.');
    expect(Category::where('code', 'SAME')->count())->toBe(1);
});

it('asks to slow down, and keeps what was typed', function () {
    $user = World::user();

    foreach (range(1, 5) as $try) {
        $this->actingAs($user)->post('/contact', ['message' => '']);
    }

    $this->from('/contact')->post('/contact', ['message' => 'Number six'])->assertRedirect('/contact')
        ->assertSessionHas('notice', FriendlyError::for(429)['message'])->assertSessionHasInput('message', 'Number six');

    // The limits of different forms do not count together.
    $event = World::event();
    $this->post("/events/{$event->slug}/join")->assertSessionMissing('notice');
    expect($event->members()->count())->toBe(1);
});

it('refuses a form that is too large with a page that explains it', function () {
    $this->call('POST', '/contact', server: ['CONTENT_LENGTH' => 999_999_999_999])->assertStatus(413)->assertSee("We couldn't upload your file.");
});

it('undoes everything when saving fails half-way', function () {
    $event = World::event();
    DB::listen(fn($query) => str_contains($query->sql, 'insert into `event_registrations`') ? throw new RuntimeException('Broken') : null);

    try {
        app(EventService::class)->join($event, World::user());
        $this->fail('It did not fail.');
    } catch (RuntimeException) {
    }

    expect($event->members()->count())->toBe(0);
});
