<?php

namespace App\Listeners;

use App\Events\TaskCompleted;
use App\Notifications\TaskCompletedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendTaskCompletedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(TaskCompleted $event): void
    {
        $task = $event->task;

        // Notify task creator and team members
        $notifyUsers = collect([$task->creator])
            ->merge($task->team->users)
            ->unique('id')
            ->filter(fn($user) => $user->id !== auth()->id());

        foreach ($notifyUsers as $user) {
            $user->notify(new TaskCompletedNotification($task));
        }
    }
}

