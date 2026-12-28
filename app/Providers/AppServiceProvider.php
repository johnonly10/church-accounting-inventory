<?php

namespace App\Providers;

use App\Listeners\RecordSecurityEvents;
use App\Models;
use App\Observers\AuditObserver;
use App\Policies;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Fortify;

class AppServiceProvider extends ServiceProvider
{
    /** Records about people and money: every change is written in the audit log. */
    private const AUDITED = [
        Models\User::class,
        Models\Shared\MinistryApplication::class,
        Models\Shared\MinistryOpening::class,
        Models\Posterity\PosterityParticipant::class,
        Models\Posterity\PosterityConsent::class,
        Models\Posterity\PosterityAttendance::class,
        Models\Leader\Contact::class,
        Models\Leader\ContactReply::class,
        Models\Staff\Revenue::class,
        Models\Staff\RevenueCashCount::class,
        Models\Staff\Expense::class,
        Models\Staff\Signature::class,
        Models\Privacy\PrivacyRequest::class,
    ];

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
        // "npm run dev" writes public/hot. When it is uploaded by mistake, the live site must still use its own built files.
        if ($this->app->isProduction()) {
            Vite::useHotFile(storage_path('framework/vite.hot'));
        }

        Paginator::useBootstrapFive();
        Password::defaults(fn() => Password::min(8)->letters()->numbers());

        Event::subscribe(RecordSecurityEvents::class);

        foreach (self::AUDITED as $model) {
            $model::observe(AuditObserver::class);
        }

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
