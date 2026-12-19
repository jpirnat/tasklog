<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\SprintTasks\SprintTaskId;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskNotFoundException;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface;

final class EditSprintTaskExtraModel
{
    private(set) string $message = '';
    private(set) string $redirect = '';

    public function __construct(
        private readonly SprintTaskRepositoryInterface $sprintTaskRepository,
    ) {}

    /**
     * Edit a sprint task's extra status.
     */
    public function setData(int $sprintTaskId, bool $isExtra): void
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

        $sprintTask->isExtra = $isExtra;
        $this->sprintTaskRepository->save($sprintTask);

        $sprintId = $sprintTask->sprintId->value;
        $this->redirect = "/sprints/$sprintId";
    }
}
