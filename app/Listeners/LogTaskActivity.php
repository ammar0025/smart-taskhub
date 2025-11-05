<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Events\TaskAssigned;
use App\Events\TaskUpdated;
use App\Events\TaskCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Spatie\Activitylog\Models\Activity;

class LogTaskActivity implements ShouldQueue
{
    use InteractsWithQueue;

    public function handleTaskCreated(TaskCreated $event): void
    {
        activity()
            ->performedOn($event->task)
            ->causedBy(auth()->user())
            ->withProperties(['team_id' => $event->task->team_id])
            ->log('Task created: ' . $event->task->title);
    }

    public function handleTaskAssigned(TaskAssigned $event): void
    {
        activity()
            ->performedOn($event->task)
            ->causedBy(auth()->user())
            ->withProperties(['assigned_to' => $event->assignedTo->id])
            ->log("Task assigned to {$event->assignedTo->name}");
    }

    public function handleTaskUpdated(TaskUpdated $event): void
    {
        activity()
            ->performedOn($event->task)
            ->causedBy(auth()->user())
            ->withProperties(['changes' => $event->changes])
            ->log('Task updated');
    }

    public function handleTaskCompleted(TaskCompleted $event): void
    {
        activity()
            ->performedOn($event->task)
            ->causedBy(auth()->user())
            ->log('Task completed: ' . $event->task->title);
    }
}

