<?php

use App\Models\Member\PepsolUserQuizAttempt;
use Tests\Support\World;

beforeEach(function () {
    $this->world = $w = World::make();
    $this->member = World::user();
    $this->quizUrl = "/{$w->pepsolName->id}/lesson/{$w->lesson->id}/quiz/{$w->quiz->id}";
    $this->question = $w->quiz->questions()->first();
    $this->attempts = fn() => PepsolUserQuizAttempt::where('user_id', $this->member->id)->get();
});

it('is taken, submitted once and scored', function () {
    $this->actingAs($this->member)->post("{$this->quizUrl}/start")->assertRedirect();
    $attempt = ($this->attempts)()->sole();
    $this->get("{$this->quizUrl}/take/{$attempt->id}")->assertOk()->assertSee('Who?');

    $right = $this->question->options()->where('is_correct', true)->value('id');
    $wrong = $this->question->options()->where('is_correct', false)->value('id');
    $this->post("{$this->quizUrl}/submit/{$attempt->id}", ['answers' => [$this->question->id => $right]])->assertRedirect("{$this->quizUrl}/result/{$attempt->id}");
    $this->post("{$this->quizUrl}/submit/{$attempt->id}", ['answers' => [$this->question->id => $wrong]]);

    expect((float) $attempt->fresh()->percentage)->toBe(100.0)->and($attempt->answers()->count())->toBe(1);
    $this->get("{$this->quizUrl}/result/{$attempt->id}")->assertOk();
});

it('continues the same attempt when Start is pressed twice', function () {
    $this->actingAs($this->member)->post("{$this->quizUrl}/start");
    $this->post("{$this->quizUrl}/start");

    expect(($this->attempts)())->toHaveCount(1);
});

it('says why a quiz cannot be taken again', function () {
    $this->world->quiz->update(['allow_retake' => false]);
    $this->actingAs($this->member)->post("{$this->quizUrl}/start");
    ($this->attempts)()->sole()->update(['status' => 'completed']);

    $this->followingRedirects()->post("{$this->quizUrl}/start")->assertOk()->assertSee('You have already taken this quiz.');
});

it('asks guests to sign in, also when the session ended during a quiz', function () {
    $this->post("{$this->quizUrl}/start")->assertRedirect('/login');
    $this->post("{$this->quizUrl}/submit/{$this->world->attempt->id}")->assertRedirect('/login');
    $this->get("{$this->quizUrl}/result/{$this->world->attempt->id}")->assertRedirect('/login');
});

it('refuses strange answers', function (mixed $answers) {
    $this->actingAs($this->member)->post("{$this->quizUrl}/start");
    $attempt = ($this->attempts)()->sole();

    expect($this->post("{$this->quizUrl}/submit/{$attempt->id}", ['answers' => $answers])->status())->toBeLessThan(500);
    expect($attempt->fresh()->passed)->toBeFalsy();
})->with(['text' => ['x'], 'lists' => [[1 => ['x' => 'y']]], 'unknown' => [[999999 => 999999]], 'none' => [null]]);
