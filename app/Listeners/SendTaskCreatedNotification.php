<?php
namespace App\Listeners;

use App\Events\TaskCreated;
use App\Models\User;
use App\Notifications\TaskCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendTaskCreatedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(TaskCreated $event)
    {
        $task = $event->task;

        $users = User::where('id', '!=', $task->user_id)->get();

        if ($users->isNotEmpty()) {
            Notification::send($users, new TaskCreatedNotification($task));
        }
    }
}
