<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\SlackMessage;
use Illuminate\Notifications\Notification;

class TaskUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Task $task,
        public array $changes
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
        $changesText = collect($this->changes)
            ->map(fn($value, $key) => ucfirst($key) . ': ' . (is_array($value) ? json_encode($value) : $value))
            ->join(', ');

        return (new MailMessage)
            ->subject("Task Updated: {$this->task->title}")
            ->line("A task has been updated.")
            ->line("Title: {$this->task->title}")
            ->line("Changes: {$changesText}")
            ->action('View Task', route('tasks.show', $this->task))
            ->line('Thank you for using Smart TaskHub!');
    }

    public function toSlack(object $notifiable): SlackMessage
    {
        $changesText = collect($this->changes)
            ->map(fn($value, $key) => ucfirst($key) . ': ' . (is_array($value) ? json_encode($value) : $value))
            ->join("\n");

        return (new SlackMessage)
            ->content("Task Updated: *{$this->task->title}*")
            ->attachment(function ($attachment) use ($changesText) {
                $attachment->title('Task Details', route('tasks.show', $this->task))
                    ->fields([
                        'Changes' => $changesText,
                        'Status' => ucfirst($this->task->status),
                    ])
                    ->color('warning');
            });
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'changes' => $this->changes,
            'message' => "Task updated: {$this->task->title}",
        ];
    }
}

