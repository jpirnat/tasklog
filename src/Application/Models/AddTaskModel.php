<?php

declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use DateTimeImmutable;
use Jp\Tasklog\Domain\Tasks\Task;
use Jp\Tasklog\Domain\Tasks\TaskId;
use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class AddTaskModel
{
    private(set) string $message = '';
    private(set) string $redirect = '';

    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
    ) {}

    /**
     * Add a sprint.
     */
    public function setData(
        string $project,
        string $category,
        string $description,
        int $pointsEstimated,
        string $notes,
    ): void {
        $this->message = '';
        $this->redirect = '';

        if (!$description) {
            $this->message = 'Please enter the task description.';
            return;
        }

        $task = new Task(
            new TaskId(),
            $project,
            $category,
            $description,
            $pointsEstimated,
            $notes,
            new DateTimeImmutable('today'),
            null,
            null,
        );

        $this->taskRepository->save($task);

        $this->redirect = '/tasks';
    }
}
