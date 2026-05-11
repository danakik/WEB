<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Models\Task;
use App\Observers\TaskObserver;

use App\Events\TaskCreated;
use App\Listeners\NotifyAssignee;
use Illuminate\Support\Facades\Event;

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
        Task::observe(TaskObserver::class);
        Event::listen(
            TaskCreated::class,
            NotifyAssignee::class
        );
    }
}
