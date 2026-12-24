<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\SprintTasks\SprintTaskId;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskNotFoundException;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface;
use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class EditSprintTaskCategoryModel
{
    private(set) string $message = '';
    private(set) bool $sprintTaskEdited = false;

    public function __construct(
        private readonly SprintTaskRepositoryInterface $sprintTaskRepository,
        private readonly TaskRepositoryInterface $taskRepository,
    ) {}

    /**
     * Edit a sprint task's category.
     */
    public function setData(int $sprintTaskId, string $category): void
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

        $sprintTask->category = $category;
        $this->sprintTaskRepository->save($sprintTask);

        // Propagate the change to the task.
        $task = $this->taskRepository->getById($sprintTask->taskId);
        $task->category = $category;
        $this->taskRepository->save($task);

        $this->sprintTaskEdited = true;
    }
}
