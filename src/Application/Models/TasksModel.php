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
                'name' => $task->name,
                'pointsEstimated' => $task->pointsEstimated,
                'notes' => $task->notes,
                'dateAdded' => $task->dateAdded->format('F j, Y'),
                'dateCompleted' => $task->dateCompleted?->format('F j, Y') ?? '',
                'dateRejected' => $task->dateRejected?->format('F j, Y') ?? '',
            ];
        }
    }
}
