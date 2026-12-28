<?php

use App\Models\Leader\Pepsol;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Tests\Support\World;

it('adds the pepsol lessons on a live site without accounts', function () {
    app()->detectEnvironment(fn() => 'production');
    app(DatabaseSeeder::class)->setContainer(app())->__invoke();
    app()->detectEnvironment(fn() => 'testing');

    expect(User::count())->toBe(0)
        ->and(Pepsol::withCount('lessons')->get()->pluck('lessons_count')->all())->toBe([10, 10, 10])
        ->and(Pepsol::whereNotNull('created_by')->count())->toBe(0);

    $this->get('/pepsol')->assertOk()->assertSee('Consolidation')->assertSee('Evangelism')->assertSee('Discipleship');

    $this->actingAs(World::user('LEADER'));
    $this->get(route('leader.pepsol.index'))->assertOk();
    $this->get(route('leader.pepsol.edit', Pepsol::first()))->assertOk();
});
