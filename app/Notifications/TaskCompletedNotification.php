<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\SlackMessage;
use Illuminate\Notifications\Notification;

class TaskCompletedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Task $task
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];
        
        if ($notifiable->email) {
            $channels[] = 'mail';
        }

        if (config('services.slack.webhook_url')) {
            $channels[] = 'slack';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Task Completed: {$this->task->title}")
            ->line("Great news! A task has been completed.")
            ->line("Title: {$this->task->title}")
            ->line("Completed by: " . auth()->user()->name)
            ->action('View Task', route('tasks.show', $this->task))
            ->line('Thank you for using Smart TaskHub!');
    }

    public function toSlack(object $notifiable): SlackMessage
    {
        return (new SlackMessage)
            ->content("🎉 Task Completed: *{$this->task->title}*")
            ->attachment(function ($attachment) {
                $attachment->title('Task Details', route('tasks.show', $this->task))
                    ->fields([
                        'Completed By' => auth()->user()->name,
                        'Team' => $this->task->team->name,
                    ])
                    ->color('good');
            });
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'completed_by' => auth()->user()->name,
            'message' => "Task completed: {$this->task->title}",
        ];
    }
}

