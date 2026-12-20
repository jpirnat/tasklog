<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\SprintTasks\SprintTaskId;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskNotFoundException;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface;
use Jp\Tasklog\Domain\Sprints\SprintId;
use Jp\Tasklog\Domain\Sprints\SprintNotFoundException;
use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;

final class EditSprintTaskSprintModel
{
    private(set) string $message = '';
    private(set) string $redirect = '';

    public function __construct(
        private readonly SprintTaskRepositoryInterface $sprintTaskRepository,
        private readonly SprintRepositoryInterface $sprintRepository,
    ) {}

    /**
     * Edit a sprint task's sprint.
     */
    public function setData(int $sprintTaskId, int $sprintId): void
    {
        $this->message = '';
        $this->redirect = '';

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

        if (!$sprintId) {
            $this->message = 'Please select a valid sprint.';
            return;
        }
        $sprintId = new SprintId($sprintId);
        try {
            $sprint = $this->sprintRepository->getById($sprintId);
        } catch (SprintNotFoundException) {
            $this->message = 'Please select a valid sprint.';
            return;
        }

        $inNewSprint = $this->sprintTaskRepository->getBySprintAndTask(
            $sprintId,
            $sprintTask->taskId,
        );
        if ($inNewSprint && $inNewSprint->id->value !== $sprintTask->id->value) {
            $this->message = 'This task is already assigned to this sprint.';
            return;
        }

        $sprintTask->sprintId = $sprint->id;
        $this->sprintTaskRepository->save($sprintTask);

        $sId = $sprintTask->sprintId->value;
        $this->redirect = "/sprints/$sId";
    }
}
