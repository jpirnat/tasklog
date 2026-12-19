<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\SprintTasks\SprintTaskId;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskNotFoundException;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface;

final class EditSprintTaskPointsEstimatedModel
{
    private(set) string $message = '';
    private(set) string $redirect = '';

    public function __construct(
        private readonly SprintTaskRepositoryInterface $sprintTaskRepository,
    ) {}

    /**
     * Edit a sprint task's estimated points.
     */
    public function setData(int $sprintTaskId, int $pointsEstimated): void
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

        $sprintTask->pointsEstimated = $pointsEstimated;
        $this->sprintTaskRepository->save($sprintTask);

        $sId = $sprintTask->sprintId->value;
        $this->redirect = "/sprints/$sId";
    }
}
