<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use App\Observers\AuditLogObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Course::observe(AuditLogObserver::class);
        Participant::observe(AuditLogObserver::class);
        Enrollment::observe(AuditLogObserver::class);
    }
}
