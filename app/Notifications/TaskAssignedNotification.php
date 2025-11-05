<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\SlackMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification implements ShouldQueue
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
        $dueDate = $this->task->due_date ? $this->task->due_date->format('Y-m-d') : 'No due date';

        return (new MailMessage)
            ->subject("Task Assigned: {$this->task->title}")
            ->line("You have been assigned a new task.")
            ->line("Title: {$this->task->title}")
            ->line("Priority: " . ucfirst($this->task->priority))
            ->line("Due Date: {$dueDate}")
            ->action('View Task', route('tasks.show', $this->task))
            ->line('Thank you for using Smart TaskHub!');
    }

    public function toSlack(object $notifiable): SlackMessage
    {
        return (new SlackMessage)
            ->to('@' . $notifiable->email)
            ->content("You've been assigned a task: *{$this->task->title}*")
            ->attachment(function ($attachment) {
                $attachment->title('Task Details', route('tasks.show', $this->task))
                    ->fields([
                        'Priority' => ucfirst($this->task->priority),
                        'Due Date' => $this->task->due_date ? $this->task->due_date->format('Y-m-d') : 'No due date',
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
            'team_id' => $this->task->team_id,
            'message' => "You have been assigned a task: {$this->task->title}",
        ];
    }
}

