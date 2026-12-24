<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\SprintTasks\SprintTaskId;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskNotFoundException;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface;

final class EditSprintTaskNotesBeforeModel
{
    private(set) string $message = '';
    private(set) bool $sprintTaskEdited = false;

    public function __construct(
        private readonly SprintTaskRepositoryInterface $sprintTaskRepository,
    ) {}

    /**
     * Edit a sprint task's (before) notes.
     */
    public function setData(int $sprintTaskId, string $notesBeforeMd): void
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

        $sprintTask->notesBeforeMd = $notesBeforeMd;
        $this->sprintTaskRepository->save($sprintTask);

        $this->sprintTaskEdited = true;
    }
}
