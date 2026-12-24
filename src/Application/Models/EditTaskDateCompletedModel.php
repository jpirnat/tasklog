<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use DateMalformedStringException;
use DateTimeImmutable;
use Jp\Tasklog\Domain\DailyEntries\DailyEntry;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryRepositoryInterface;
use Jp\Tasklog\Domain\Tasks\TaskId;
use Jp\Tasklog\Domain\Tasks\TaskNotFoundException;
use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class EditTaskDateCompletedModel
{
    private(set) string $message = '';
    private(set) string $redirect = '';

    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly DailyEntryRepositoryInterface $entryRepository,
    ) {}

    /**
     * Edit a task's date completed.
     */
    public function setData(int $taskId, string $dateCompleted, bool $addEntry): void
    {
        $this->message = '';
        $this->redirect = '';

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
            $dateCompleted = $dateCompleted !== ''
                ? new DateTimeImmutable($dateCompleted)
                : null;
        } catch (DateMalformedStringException) {
            $this->message = 'Please enter a valid date.';
            return;
        }

        $task->dateCompleted = $dateCompleted;
        $this->taskRepository->save($task);

        if ($addEntry) {
            $entry = DailyEntry::createFromTask($task);
            $this->entryRepository->save($entry);
        }

        $this->redirect = '/tasks';
    }
}
