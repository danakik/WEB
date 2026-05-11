<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;

class GenerateTaskReport extends Command
{
    protected $signature = 'tasks:report {--project_id=}';

    protected $description = 'Generate tasks report';

    public function handle(): int
    {
        $projectId = $this->option('project_id');

        $this->info('TASKS REPORT');

        $query = Task::query();

        if ($projectId) {
            $query->where('project_id', $projectId);
            $this->info("Filter: project_id = {$projectId}");
        }

        $tasks = $query->get();

        if ($tasks->isEmpty()) {
            $this->warn('No tasks found');
            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Title', 'Status', 'Deadline'],
            $tasks->map(function ($task) {
                return [
                    $task->id,
                    $task->title,
                    $task->status,
                    $task->due_date,
                ];
            })
        );

        $this->info("Total tasks: " . $tasks->count());

        return self::SUCCESS;
    }
}