<?php

use App\Http\Services\Dance\DancePracticeService;
use App\Http\Services\Media\MediaAssignmentService;
use App\Http\Services\Music\MusicPracticeService;
use App\Models\Leader\Contact;
use App\Models\Leader\ContactReply;
use App\Models\Media\MediaAssignment;
use App\Models\Music\MusicEvent;
use App\Models\Music\MusicPractice;
use App\Models\Staff\Revenue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\Support\Forms;
use Tests\Support\World;

beforeEach(function () {
    Mail::fake();
    $this->world = World::make();
});

it('gives the last place of an event to one member', function () {
    $event = World::event(['capacity' => 1]);
    [$first, $second] = [World::user(), World::user()];

    $this->actingAs($first)->post("/events/{$event->slug}/join");
    $this->post("/events/{$event->slug}/join");
    $this->actingAs($second)->post("/events/{$event->slug}/join")->assertSessionHas('error');
    expect($event->members()->pluck('users.id')->all())->toBe([$first->id]);

    $this->actingAs($first)->delete("/events/{$event->slug}/join");
    $this->actingAs($second)->post("/events/{$event->slug}/join");
    expect($event->members()->pluck('users.id')->all())->toBe([$second->id]);
});

it('does not mark a seat of a plan that was changed', function () {
    $plan = $this->world->plan->fresh();
    $seat = ['row' => 0, 'seat' => 1, 'occupied' => true, 'version' => $plan->updated_at->timestamp];

    $this->actingAs($this->world->users['MEMBER'])->putJson("/seating-plans/{$plan->id}/seats", $seat)->assertOk()->assertJsonPath('occupied', ['0-1']);
    $this->putJson("/seating-plans/{$plan->id}/seats", ['version' => 1] + $seat)->assertStatus(409);
    $this->putJson("/seating-plans/{$plan->id}/seats", ['seat' => 500] + $seat)->assertUnprocessable();
});

it('does not save a reply when its email cannot be sent', function () {
    config(['mail.default' => 'smtp']);
    Mail::shouldReceive('to->send')->once()->andThrow(new TransportException('No connection'));

    $this->actingAs($this->world->users['LEADER'])->from('/leader/contacts')
        ->post("/leader/contacts/send-reply/{$this->world->contact->id}", ['reply_message' => 'Thank you for writing to us.'])
        ->assertRedirect()->assertSessionHas('error');
    expect(ContactReply::count())->toBe(0);
});

it('saves the work also when an email fails', function (string $form, string $table) {
    Notification::shouldReceive('send')->andThrow(new TransportException('No connection'));
    [$method, $url, $fields] = Forms::all($this->world)[$form];
    $before = DB::table($table)->count();

    $this->actingAs($this->world->users[Forms::role($form)])->call($method, $url, $fields)->assertRedirect()->assertSessionHasNoErrors();
    expect(DB::table($table)->count())->toBe($before + 1);
})->with([['music practice', 'music_practices'], ['member application', 'ministry_applications'], ['media assignment', 'media_assignments']]);

it('shows a member the practices they are expected at, without a query for each one', function () {
    $w = $this->world;
    [$drummer, $other] = [$w->users['MUSIC'], World::user('MUSIC')];
    $free = ['starts_at' => now()->addDays(4), 'ends_at' => now()->addDays(4)->addHour(), 'location' => 'Room'];
    $everyone = MusicPractice::create($free);
    $practices = app(MusicPracticeService::class);

    foreach ([$drummer, $other, $w->users['MEMBER'], $w->users['DANCE']] as $user) {
        $expected = MusicPractice::orderBy('starts_at')->get()->filter(fn($practice) => $practices->people($practice)->contains($user))->values();
        expect($practices->forUser($user)->modelKeys())->toBe($expected->modelKeys());
    }

    expect($practices->forUser($drummer)->modelKeys())->toBe([$w->musicPractice->id, $everyone->id])
        ->and($practices->forUser($other)->modelKeys())->toBe([$everyone->id])
        ->and(app(DancePracticeService::class)->forUser($w->users['DANCE']))->toHaveCount(1);

    foreach (range(1, 10) as $day) {
        MusicPractice::create($free);
    }

    DB::enableQueryLog();
    $practices->forUser($drummer);
    expect(count(DB::getQueryLog()))->toBeLessThan(7);
});

it('counts the media team of a service, also when the service belongs to an event of the website', function () {
    $w = $this->world;
    $service = $w->service->fresh();
    MediaAssignment::create(['music_event_id' => $service->id, 'user_id' => $w->users['MEDIA']->id, 'duty' => 'Sound']);
    $linked = MusicEvent::create(['event_id' => $w->churchEvent->id] + $service->only(['name', 'starts_at', 'ends_at', 'location']));

    foreach ([1, 2] as $person) {
        MediaAssignment::create(['event_id' => $w->churchEvent->id, 'user_id' => World::user('MEDIA')->id, 'duty' => 'Sound']);
    }

    $media = app(MediaAssignmentService::class);
    expect($media->countFor($service))->toBe(1)->and($media->countFor($linked))->toBe(2);
});

it('keeps finance records that are still in use', function () {
    $w = $this->world;
    $staff = $this->actingAs($w->users['STAFF']);
    $w->category->delete();
    $w->revenueType->delete();

    $staff->delete("/staff/categories/{$w->category->id}/force-delete");
    $staff->delete("/staff/revenue-types/{$w->revenueType->id}/force-delete");

    expect(DB::table('categories')->where('id', $w->category->id)->exists())->toBeTrue()
        ->and(DB::table('revenue_types')->where('id', $w->revenueType->id)->exists())->toBeTrue()
        ->and(Revenue::count())->toBe(1);
});

it('adds money without rounding mistakes', function () {
    foreach ([0.1, 0.2, 100.33] as $amount) {
        Revenue::create(['amount' => $amount] + $this->world->revenue->only(['revenue_collection_id', 'revenue_type_id', 'payment_method', 'beneficiary']));
    }

    expect((string) Revenue::sum('amount'))->toBe('600.88');
});

it('opens every list with many records without a query for each row', function () {
    $counts = [];
    $pages = siteRoutes('GET')->reject(fn($route) => str_contains($route->uri(), '{') || str_contains($route->uri(), 'pdf'));
    $measure = function (int $round) use (&$counts, $pages) {
        foreach ($pages as $route) {
            $this->actingAs($this->world->users[rolesFor($route)[0] ?? 'MEMBER']->fresh());
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->get('/' . $route->uri());
            $counts[$route->uri()][$round] = count(DB::getQueryLog());
        }
    };

    $measure(0);
    $measure(1);

    // Four more of everything
    foreach ($this->world->records as $name => $record) {
        foreach (range(1, 4) as $copy) {
            try {
                DB::transaction(fn() => duplicate($record));
            } catch (Throwable) {
                // One of these is enough, such as the opening of a ministry
            }
        }
    }

    // The copies also make notifications. Send them now, so they do not count for the first page
    app(Illuminate\Support\Defer\DeferredCallbackCollection::class)->invoke();

    $measure(2);
    $slow = array_filter($counts, fn($count) => $count[2] - $count[1] > 3);
    expect($slow)->toBe([]);
});

// A copy of a record and everything that belongs to it one step down
function duplicate(Illuminate\Database\Eloquent\Model $record): void
{
    $copy = $record->fresh()->replicate();

    foreach (['slug', 'code', 'name', 'title'] as $field) {
        if ($copy->{$field} && is_string($copy->{$field})) {
            $copy->{$field} .= ' ' . uniqid();
        }
    }

    foreach (['user_id', 'guardian_id'] as $field) {
        if ($copy->{$field} && !$record instanceof Contact) {
            $copy->{$field} = World::user()->id;
        }
    }

    $copy->save();
}
