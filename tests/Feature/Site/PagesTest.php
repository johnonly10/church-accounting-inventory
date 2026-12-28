<?php

use App\Models\User;
use Tests\Support\World;

beforeEach(function () {
    $this->world = World::make();
});

it('opens every page for the people who may see it', function (string $role) {
    $broken = [];

    foreach (siteRoutes('GET') as $route) {
        $roles = rolesFor($route);

        if ($role === 'guest' ? $roles !== null : ($roles !== null && !in_array($role, $roles, true))) {
            continue;
        }

        // Only the member who took the quiz can open it.
        if (str_contains($route->uri(), '{attempt}') && $role !== 'MEMBER') {
            continue;
        }

        if ($role !== 'guest') {
            $this->actingAs($this->world->users[$role]);
        }

        $url = $this->world->url($route->uri());
        $response = $this->get($url);

        if ($response->status() >= 400) {
            $broken[] = "{$url}: {$response->status()} {$response->exception?->getMessage()}";
        }
    }

    expect($broken)->toBe([]);
})->with(['guest', ...array_keys(User::getRoleOptions())]);

it('keeps people out of the pages of other roles', function (string $role) {
    $open = [];

    foreach (['GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
        foreach (siteRoutes($method) as $route) {
            $roles = rolesFor($route);

            if ($roles === null || in_array($role, $roles, true)) {
                continue;
            }

            $url = $this->world->url($route->uri());
            $status = $this->actingAs($this->world->users[$role])->call($method, $url)->status();

            if ($status !== 403) {
                $open[] = "{$method} {$url}: {$status}";
            }
        }
    }

    expect($open)->toBe([]);
})->with(array_keys(User::getRoleOptions()));

it('sends guests to the sign-in page', function () {
    $open = [];

    foreach (['GET', 'POST', 'PUT', 'PATCH', 'DELETE'] as $method) {
        foreach (siteRoutes($method) as $route) {
            if (rolesFor($route) === null) {
                continue;
            }

            $url = $this->world->url($route->uri());
            $response = $this->call($method, $url);

            if (!$response->isRedirect(route('login'))) {
                $open[] = "{$method} {$url}: {$response->status()}";
            }
        }
    }

    expect($open)->toBe([]);
});
