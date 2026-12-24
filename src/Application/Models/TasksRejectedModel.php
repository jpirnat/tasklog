<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class TasksRejectedModel
{
    private(set) array $tasks = [];

    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
    ) {}

    /**
     * Set data for the rejected tasks page.
     */
    public function setData(): void
    {
        $this->tasks = [];

        $tasks = $this->taskRepository->getRejected();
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
                'dateRejectedValue' => $task->dateRejectedValue,
                'dateRejectedText' => $task->dateRejectedText,
            ];
        }
    }
}
