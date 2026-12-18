<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class TasksModel
{
    private(set) array $tasks = [];

    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
    ) {}

    /**
     * Set data for the tasks page.
     */
    public function setData(): void
    {
        $this->tasks = [];

        $tasks = $this->taskRepository->getAll();
        foreach ($tasks as $task) {
            $this->tasks[] = [
                'id' => $task->id->value,
                'project' => $task->project,
                'category' => $task->category,
                'description' => $task->description,
                'pointsEstimated' => $task->pointsEstimated,
                'notesMd' => $task->notesMd,
                'dateAddedValue' => $task->dateAdded->format('Y-m-d'),
                'dateAddedText' => $task->dateAdded->format('F j, Y'),
                'dateCompletedValue' => $task->dateCompleted?->format('Y-m-d') ?? '',
                'dateCompletedText' => $task->dateCompleted?->format('F j, Y') ?? '',
                'dateRejectedValue' => $task->dateRejected?->format('Y-m-d') ?? '',
                'dateRejectedText' => $task->dateRejected?->format('F j, Y') ?? '',
            ];
        }
    }
}
