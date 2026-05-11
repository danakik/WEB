<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use Illuminate\Support\Facades\Log;

class NotifyAssignee
{
    public function handle(TaskCreated $event): void
    {
        $task = $event->task;

        Log::info('New task assigned notification', [
            'task_id' => $task->id,
            'assignee_id' => $task->assignee_id,
            'message' => 'You have a new task assigned'
        ]);
    }
}