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
     * Get all tasks.
     *
     * @return Task[] Indexed by id. Ordered by date added desc.
     */
    public function getAll(): array;

    /**
     * Save a task.
     */
    public function save(Task $task): void;
}
