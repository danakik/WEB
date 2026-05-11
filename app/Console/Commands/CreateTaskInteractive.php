<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Task;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';

    protected $description = 'Create task interactively';

    public function handle(): int
    {
        $title = $this->ask('Введіть назву задачі');

        $description = $this->ask('Короткий опис (необов’язково)');

        $dueDate = $this->ask('Дата дедлайну (у форматі YYYY-MM-DD)');

        $status = $this->choice(
            'Оберіть статус',
            ['new', 'in_progress', 'done'],
            0
        );

        $assigneeId = $this->ask('ID виконавця (або залиште порожнім)');

        $confirm = $this->confirm('Створити цю задачу?', true);

        if (!$confirm) {
            $this->warn('Створення задачі скасовано');
            return self::SUCCESS;
        }

        $task = Task::create([
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'project_id' => 1,
            'author_id' => 1,
            'assignee_id' => $assigneeId ?: null,
            'due_date' => $dueDate ?: null,
        ]);

        $this->info("Задача '{$task->title}' створена з ID: {$task->id}");

        return self::SUCCESS;
    }
}