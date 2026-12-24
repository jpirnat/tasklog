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
    private(set) bool $taskEdited = false;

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
            $dateCompleted = $dateCompleted !== ''
                ? new DateTimeImmutable($dateCompleted)
                : null;
        } catch (DateMalformedStringException) {
            $this->message = 'Please enter a valid date.';
            return;
        }

        if ($addEntry && $dateCompleted === null) {
            $this->message = 'Please enter a date to add a daily entry.';
            return;
        }

        $task->dateCompleted = $dateCompleted;
        $this->taskRepository->save($task);

        if ($addEntry && $dateCompleted) {
            $entry = DailyEntry::createFromTask($dateCompleted, $task);
            $this->entryRepository->save($entry);
        }

        $this->taskEdited = true;
    }
}
