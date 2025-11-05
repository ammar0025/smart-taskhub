<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\SlackMessage;
use Illuminate\Notifications\Notification;

class TaskCreatedNotification extends Notification implements ShouldQueue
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
            ->subject("New Task: {$this->task->title}")
            ->line("A new task has been created in your team.")
            ->line("Title: {$this->task->title}")
            ->line("Priority: " . ucfirst($this->task->priority))
            ->action('View Task', route('tasks.show', $this->task))
            ->line('Thank you for using Smart TaskHub!');
    }

    public function toSlack(object $notifiable): SlackMessage
    {
        return (new SlackMessage)
            ->content("New Task Created: *{$this->task->title}*")
            ->attachment(function ($attachment) {
                $attachment->title('Task Details', route('tasks.show', $this->task))
                    ->fields([
                        'Team' => $this->task->team->name,
                        'Priority' => ucfirst($this->task->priority),
                        'Status' => ucfirst($this->task->status),
                        'Created By' => $this->task->creator->name,
                    ]);
            });
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'team_id' => $this->task->team_id,
            'team_name' => $this->task->team->name,
            'message' => "New task created: {$this->task->title}",
        ];
    }
}

