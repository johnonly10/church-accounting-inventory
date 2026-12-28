<?php

namespace App\Providers;

use App\Policies;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // The site has its own login pages. Fortify's own pages have no views here and only gave errors.
        Fortify::ignoreRoutes();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // All ministries share one application model, so each has a gate of its own.
        // The policies of the other models are found by Laravel through their names.
        Gate::define('ushering.applications', [Policies\Ushering\ApplicationPolicy::class, 'manage']);
        Gate::define('music.applications', [Policies\Music\MusicApplicationPolicy::class, 'manage']);
        Gate::define('dance.applications', [Policies\Dance\DanceApplicationPolicy::class, 'manage']);
        Gate::define('media.applications', [Policies\Media\MediaApplicationPolicy::class, 'manage']);
        Gate::define('maintenance.applications', [Policies\Maintenance\MaintenanceApplicationPolicy::class, 'manage']);
        Gate::define('posterity.applications', [Policies\Posterity\PosterityApplicationPolicy::class, 'manage']);
    }
}
