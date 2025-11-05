<?php

namespace App\Providers;

use App\Events\TaskCreated;
use App\Events\TaskAssigned;
use App\Events\TaskUpdated;
use App\Events\TaskCompleted;
use App\Listeners\SendTaskCreatedNotification;
use App\Listeners\SendTaskAssignedNotification;
use App\Listeners\SendTaskUpdatedNotification;
use App\Listeners\SendTaskCompletedNotification;
use App\Listeners\LogTaskActivity;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        TaskCreated::class => [
            SendTaskCreatedNotification::class,
            LogTaskActivity::class . '@handleTaskCreated',
        ],
        TaskAssigned::class => [
            SendTaskAssignedNotification::class,
            LogTaskActivity::class . '@handleTaskAssigned',
        ],
        TaskUpdated::class => [
            SendTaskUpdatedNotification::class,
            LogTaskActivity::class . '@handleTaskUpdated',
        ],
        TaskCompleted::class => [
            SendTaskCompletedNotification::class,
            LogTaskActivity::class . '@handleTaskCompleted',
        ],
    ];

    public function boot(): void
    {
        //
    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}

