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
     * Get tasks for the board page.
     *
     * @return Task[] Indexed by id. Ordered by list id, then position in list.
     */
    public function getForBoard(): array;

    /**
     * Get unscheduled tasks.
     *
     * @return Task[] Indexed by id. Ordered by date added desc.
     */
    public function getUnscheduled(): array;

    /**
     * Get completed tasks.
     *
     * @return Task[] Indexed by id. Ordered by date completed desc.
     */
    public function getCompleted(): array;

    /**
     * Get rejected tasks.
     *
     * @return Task[] Indexed by id. Ordered by date rejected desc.
     */
    public function getRejected(): array;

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
