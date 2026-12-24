<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use DateMalformedStringException;
use DateTimeImmutable;
use Jp\Tasklog\Domain\DailyEntries\DailyEntry;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryRepositoryInterface;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskId;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskNotFoundException;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface;
use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class EditSprintTaskDateCompletedModel
{
    private(set) string $message = '';
    private(set) bool $sprintTaskEdited = false;

    public function __construct(
        private readonly SprintTaskRepositoryInterface $sprintTaskRepository,
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly DailyEntryRepositoryInterface $entryRepository,
    ) {}

    /**
     * Edit a sprint task's date completed.
     */
    public function setData(int $sprintTaskId, string $dateCompleted, bool $addEntry): void
    {
        $this->message = '';
        $this->sprintTaskEdited = false;

        if (!$sprintTaskId) {
            $this->message = 'Please edit a valid sprint task.';
            return;
        }
        $sprintTaskId = new SprintTaskId($sprintTaskId);
        try {
            $sprintTask = $this->sprintTaskRepository->getById($sprintTaskId);
        } catch (SprintTaskNotFoundException) {
            $this->message = 'Please edit a valid sprint task.';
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

        $sprintTask->dateCompleted = $dateCompleted;
        $this->sprintTaskRepository->save($sprintTask);

        // Propagate the change to the task IF the task is not already completed.
        if ($dateCompleted) {
            $task = $this->taskRepository->getById($sprintTask->taskId);
            if (!$task->dateCompleted) {
                $task->dateCompleted = $dateCompleted;
                $this->taskRepository->save($task);
            }
        }

        if ($addEntry && $dateCompleted) {
            $entry = DailyEntry::createFromSprintTask($dateCompleted, $sprintTask);
            $this->entryRepository->save($entry);
        }

        $this->sprintTaskEdited = true;
    }
}
