<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use DateMalformedStringException;
use DateTimeImmutable;
use Jp\Tasklog\Domain\Tasks\TaskId;
use Jp\Tasklog\Domain\Tasks\TaskNotFoundException;
use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class EditTaskDateRejectedModel
{
    private(set) string $message = '';
    private(set) bool $taskEdited = false;

    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
    ) {}

    /**
     * Edit a task's date rejected.
     */
    public function setData(int $taskId, string $dateRejected): void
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


        try {
            $dateRejected = $dateRejected !== ''
                ? new DateTimeImmutable($dateRejected)
                : null;
        } catch (DateMalformedStringException) {
            $this->message = 'Please enter a valid date.';
            return;
        }

        $task->dateRejected = $dateRejected;
        $this->taskRepository->save($task);

        $this->taskEdited = true;
    }
}
