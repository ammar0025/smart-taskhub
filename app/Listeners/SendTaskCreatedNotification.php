<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Notifications\TaskCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendTaskCreatedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(TaskCreated $event): void
    {
        $task = $event->task;

        // Notify team members
        foreach ($task->team->users as $member) {
            if ($member->id !== $task->created_by) {
                $member->notify(new TaskCreatedNotification($task));
            }
        }
    }
}

