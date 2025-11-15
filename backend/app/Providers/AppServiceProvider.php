<?php

namespace App\Providers;

use App\Events\AttendanceRecorded;
use App\Listeners\SendAttendanceNotification;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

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
        // Register event listeners
        Event::listen(
            AttendanceRecorded::class,
            SendAttendanceNotification::class,
        );
    }
}
