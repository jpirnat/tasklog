<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;
use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class TasksModel
{
    private(set) array $tasks = [];
    private(set) array $sprints = [];

    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly SprintRepositoryInterface $sprintRepository,
    ) {}

    /**
     * Set data for the tasks page.
     */
    public function setData(): void
    {
        $this->tasks = [];
        $this->sprints = [];

        $tasks = $this->taskRepository->getUnscheduled();
        foreach ($tasks as $task) {
            $this->tasks[] = [
                'id' => $task->id->value,
                'project' => $task->project,
                'category' => $task->category,
                'description' => $task->description,
                'pointsEstimated' => $task->pointsEstimated,
                'notesMd' => $task->notesMd,
                'dateAddedValue' => $task->dateAddedValue,
                'dateAddedText' => $task->dateAddedText,
                'dateCompletedValue' => $task->dateCompletedValue,
                'dateCompletedText' => $task->dateCompletedText,
                'dateRejectedValue' => $task->dateRejectedValue,
                'dateRejectedText' => $task->dateRejectedText,
            ];
        }

        $sprints = $this->sprintRepository->getAvailable();
        foreach ($sprints as $sprint) {
            $this->sprints[] = [
                'id' => $sprint->id->value,
                'beginText' => $sprint->beginText,
                'endText' => $sprint->endText,
            ];
        }
    }
}
