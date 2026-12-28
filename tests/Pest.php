<?php

use Illuminate\Support\Facades\Route;

pest()->extend(Tests\TestCase::class)
    ->use(Illuminate\Foundation\Testing\RefreshDatabase::class)
    ->in('Feature');

/**
 * The site's own routes, without the ones of the packages and the signed links of emails.
 *
 * @return Illuminate\Support\Collection<int, Illuminate\Routing\Route>
 */
function siteRoutes(string $method): Illuminate\Support\Collection
{
    return collect(Route::getRoutes()->getRoutesByMethod()[$method] ?? [])
        ->reject(fn($route) => preg_match('#^(flux|livewire|storage|_|up$|auth/google|email/verify|data-privacy-requests/confirm)#', $route->uri()))
        ->values();
}

/** The roles that may open a route, or null when it is not only for some roles. */
function rolesFor(Illuminate\Routing\Route $route): ?array
{
    $guard = collect($route->gatherMiddleware())->first(fn($name) => is_string($name) && str_starts_with($name, 'roletype:'));

    return $guard ? explode(',', substr($guard, 9)) : null;
}
