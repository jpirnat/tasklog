<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Tasks\TaskId;
use Jp\Tasklog\Domain\Tasks\TaskNotFoundException;
use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class EditTaskNotesModel
{
    private(set) string $message = '';
    private(set) bool $taskEdited = false;

    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
    ) {}

    /**
     * Edit a task's notes.
     */
    public function setData(int $taskId, string $notesMd): void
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

        $task->notesMd = $notesMd;
        $this->taskRepository->save($task);

        $this->taskEdited = true;
    }
}
