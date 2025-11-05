<?php

namespace App\Listeners;

use App\Events\TaskUpdated;
use App\Notifications\TaskUpdatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendTaskUpdatedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(TaskUpdated $event): void
    {
        $task = $event->task;
        $changes = $event->changes;

        // Notify task assignee and creator
        $notifyUsers = collect([$task->assignee, $task->creator])
            ->filter()
            ->unique('id');

        foreach ($notifyUsers as $user) {
            if ($user->id !== auth()->id()) {
                $user->notify(new TaskUpdatedNotification($task, $changes));
            }
        }
    }
}

