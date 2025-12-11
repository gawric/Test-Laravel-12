<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskCreatedNotification extends Notification
{
    use Queueable;

    protected $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {

        return (new MailMessage)
            ->subject('Новая задача создана')
            ->greeting('Привет!')
            ->line('Создана новая задача.')
            ->line('Название задачи: ' . $this->task->title)
            ->line('Описание: ' . $this->task->description)
            ->action('Посмотреть задачу', url('/tasks/' . $this->task->id))
            ->line('Спасибо за использование нашего приложения!');
    }

    public function toArray($notifiable)
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'message' => 'Создана новая задача.',
        ];
    }
}
