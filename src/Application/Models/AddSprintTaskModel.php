<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Sprints\SprintId;
use Jp\Tasklog\Domain\Sprints\SprintNotFoundException;
use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;
use Jp\Tasklog\Domain\SprintTasks\SprintTask;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskId;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface;
use Jp\Tasklog\Domain\Tasks\TaskId;
use Jp\Tasklog\Domain\Tasks\TaskNotFoundException;
use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class AddSprintTaskModel
{
    private(set) string $message = '';
    private(set) bool $sprintTaskAdded = false;

    public function __construct(
        private readonly SprintRepositoryInterface $sprintRepository,
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly SprintTaskRepositoryInterface $sprintTaskRepository,
    ) {}

    /**
     * Add a sprint task.
     */
    public function setData(
        int $sprintId,
        int $taskId,
    ): void {
        $this->message = '';
        $this->sprintTaskAdded = false;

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

        if (!$taskId) {
            $this->message = 'Please select a valid task.';
            return;
        }
        $taskId = new TaskId($taskId);
        try {
            $task = $this->taskRepository->getById($taskId);
        } catch (TaskNotFoundException) {
            $this->message = 'Please select a valid task.';
            return;
        }

        $isExtra = $sprint->isCurrent;

        $sprintTask = new SprintTask(
            new SprintTaskId(),
            $sprint->id,
            $task->id,
            $task->project,
            $task->category,
            $task->description,
            $task->pointsEstimated,
            0,
            $isExtra,
            $task->dateCompleted,
            $task->notesMd,
            '',
        );

        $this->sprintTaskRepository->save($sprintTask);

        $this->sprintTaskAdded = true;
    }
}
