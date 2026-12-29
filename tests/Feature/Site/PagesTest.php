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

        // Only the member who took the quiz can open it
        if (str_contains($route->uri(), '{attempt}') && $role !== 'MEMBER') {
            continue;
        }

        if ($role !== 'guest') {
            $this->actingAs($this->world->users[$role]);
        }

        $url = $this->world->url($route->uri());
        $response = $this->get($url);

        if ($response->getStatusCode() >= 400) {
            $broken[] = "{$url}: {$response->getStatusCode()} {$response->exception?->getMessage()}";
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
            $status = $this->actingAs($this->world->users[$role])->call($method, $url)->getStatusCode();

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
                $open[] = "{$method} {$url}: {$response->getStatusCode()}";
            }
        }
    }

    expect($open)->toBe([]);
});

it('has only working links in the footer', function () {
    $html = Str::between($this->get('/about')->assertOk()->getContent(), '<footer', '</footer>');
    preg_match_all('/href="([^"]*)"/', $html, $links);

    expect($links[1])->not->toBeEmpty()->not->toContain('#')
        ->and($html)->not->toContain('Instagram')->not->toContain('YouTube')->not->toContain('Donations');

    foreach (array_filter($links[1], fn($link) => str_starts_with($link, url('/'))) as $link) {
        expect($this->get($link)->getStatusCode())->toBeIn([200, 302]);
    }
});
