<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Tasks\TaskId;
use Jp\Tasklog\Domain\Tasks\TaskNotFoundException;
use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class EditTaskDescriptionModel
{
    private(set) string $message = '';
    private(set) bool $taskEdited = false;

    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
    ) {}

    /**
     * Edit a task's description.
     */
    public function setData(int $taskId, string $description): void
    {
        $this->message = '';
        $this->taskEdited = false;

        if (!$taskId) {
            $this->message = 'Please edit a valid task.';
            return;
        }
        $taskId = new TaskId($taskId);
        try {
            $task = $this->taskRepository->getById($taskId);
        } catch (TaskNotFoundException) {
            $this->message = 'Please edit a valid task.';
            return;
        }

        if (!$description) {
            $this->message = 'Please enter a task description.';
            return;
        }

        $task->description = $description;
        $this->taskRepository->save($task);

        $this->taskEdited = true;
    }
}
