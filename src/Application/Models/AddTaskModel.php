<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use DateTimeImmutable;
use Jp\Tasklog\Domain\Lists\ListId;
use Jp\Tasklog\Domain\Tasks\Task;
use Jp\Tasklog\Domain\Tasks\TaskId;
use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class AddTaskModel
{
    private(set) string $message = '';
    private(set) bool $taskAdded = false;

    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
    ) {}

    /**
     * Add a sprint.
     */
    public function setData(
        int $listId,
        string $project,
        string $category,
        string $description,
        int $pointsEstimated,
        string $notes,
    ): void {
        $this->message = '';
        $this->taskAdded = false;

        if (!$description) {
            $this->message = 'Please enter a task description.';
            return;
        }

        $task = new Task(
            new TaskId(),
            new ListId($listId),
            1,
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

        $this->taskAdded = true;
    }
}
