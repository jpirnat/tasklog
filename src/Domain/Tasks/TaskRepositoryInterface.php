<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\Tasks;

interface TaskRepositoryInterface
{
    /**
     * Get a task by its id.
     *
     * @throws TaskNotFoundException if no task exists with this id.
     */
    public function getById(TaskId $taskId): Task;

    /**
     * Save a task.
     */
    public function save(Task $task): void;
}
