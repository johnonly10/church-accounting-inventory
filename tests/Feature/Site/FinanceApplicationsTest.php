<?php

use App\Models\Shared\MinistryApplication;
use App\Models\Shared\MinistryOpening;
use App\Models\Staff\Ministry;
use Tests\Support\World;

beforeEach(function () {
    [$this->staff, $this->member] = [World::user('STAFF'), World::user('MEMBER')];
    $this->apply = fn() => $this->actingAs($this->member)->post('/member/ministry-application', [
        'ministry_id' => Ministry::forRole('STAFF')->id, 'contact_number' => '0917', 'reason' => 'I love to serve',
    ]);
});

it('uses the Finance Ministry that is already there', function () {
    $finance = Ministry::create(['name' => 'Finance Ministry']);

    expect(Ministry::forRole('STAFF')->id)->toBe($finance->id)
        ->and(Ministry::where('name', 'like', '%Staff%')->exists())->toBeFalse()
        ->and($finance->fresh()->roletype)->toBe('STAFF');
});

it('lets the staff open applications and accept a member, who gets no access to the money', function () {
    ($this->apply)();
    expect(MinistryApplication::count())->toBe(0);

    $this->actingAs($this->staff)->get('/staff')->assertOk()->assertSee('Applications')->assertDontSee('Waiting for you');
    $this->put('/staff/application-settings', ['is_open' => 1, 'slots' => 1, 'message' => 'Come and serve'])->assertSessionHasNoErrors()->assertRedirect('/staff/applications');

    $this->actingAs($this->member)->get('/member/profiles?tab=ministry')->assertOk()->assertSee('Finance Ministry')->assertSee('Come and serve');
    ($this->apply)()->assertSessionHasNoErrors();
    $application = MinistryApplication::sole();

    $this->actingAs($this->staff)->get('/staff')->assertSee('Waiting for you')->assertSee('application is open');
    $this->get('/staff/applications')->assertOk()->assertSee($this->member->name);
    $this->get("/staff/applications/{$application->id}")->assertOk()->assertSee('I love to serve');
    $this->put("/staff/applications/{$application->id}/accept", ['reply' => 'Welcome'])->assertSessionHasNoErrors();

    $member = $this->member->fresh();
    expect($application->fresh()->status)->toBe('accepted')
        ->and($member->ministry->name)->toBe('Finance Ministry')
        ->and($member->roletype)->toBe('MEMBER')
        ->and(MinistryOpening::sole()->slots)->toBe(0)
        ->and((new App\Mail\ApplicationUpdated($application->fresh()))->render())->toContain('faithful steward');

    $this->actingAs($member)->get('/staff/revenues')->assertDontSee('Add Revenue');
    expect($this->get('/staff/revenues')->status())->not->toBe(200);
});

it('keeps the applications of other ministries apart', function () {
    $music = Ministry::forRole('MUSIC');
    $other = MinistryApplication::create(['ministry_id' => $music->id, 'user_id' => $this->member->id, 'contact_number' => '0917', 'reason' => 'Songs']);
    $finance = MinistryApplication::create(['ministry_id' => Ministry::forRole('STAFF')->id, 'user_id' => World::user('MEMBER')->id, 'contact_number' => '0917', 'reason' => 'Numbers']);

    $this->actingAs($this->staff)->get("/staff/applications/{$other->id}")->assertForbidden();
    $this->put("/staff/applications/{$other->id}/accept")->assertForbidden();
    $this->actingAs(World::user('MUSIC'))->get("/music/applications/{$finance->id}")->assertForbidden();
});

it('has interviews but no tryouts, and the other ministries keep both', function () {
    $day = ['interview_at' => now()->addDays(4)->format('Y-m-d\TH:i'), 'interview_place' => 'Office'];

    foreach (['STAFF' => false, 'MUSIC' => true] as $role => $tryouts) {
        $area = strtolower($role);
        $application = MinistryApplication::create(['ministry_id' => Ministry::forRole($role)->id, 'user_id' => World::user('MEMBER')->id, 'contact_number' => '0917', 'reason' => 'To serve']);
        $url = "/{$area}/applications/{$application->id}";
        $email = (new App\Mail\ApplicationUpdated($application))->render();
        $this->actingAs(World::user($role));

        foreach (["/{$area}/applications", $url] as $page) {
            expect(str_contains(strtolower($this->get($page)->assertOk()->getContent()), 'tryout'))->toBe($tryouts);
        }
        expect(str_contains($email, 'tryout'))->toBe($tryouts);

        $response = $this->put("{$url}/interview", $day + ['interview_type' => 'tryout']);
        $tryouts ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrors('interview_type');

        // The form of the Finance Ministry does not send a type
        $this->put("{$url}/interview", $day + ($tryouts ? ['interview_type' => 'interview'] : []))->assertSessionHasNoErrors();
        expect($application->fresh()->only('status', 'interview_type'))->toBe(['status' => 'interview', 'interview_type' => 'interview']);
    }
});
