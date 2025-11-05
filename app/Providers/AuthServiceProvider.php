<?php

namespace App\Providers;

use App\Models\Task;
use App\Models\Team;
use App\Policies\TaskPolicy;
use App\Policies\TeamPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Task::class => TaskPolicy::class,
        Team::class => TeamPolicy::class,
    ];

    public function boot(): void
    {
        // Define gates for role-based permissions
        Gate::define('assign-tasks', function ($user) {
            return $user->canAssignTasks();
        });

        Gate::define('manage-teams', function ($user) {
            return $user->isAdmin() || $user->isManager();
        });

        Gate::define('view-activity-logs', function ($user) {
            return $user->isAdmin() || $user->isManager();
        });
    }
}

