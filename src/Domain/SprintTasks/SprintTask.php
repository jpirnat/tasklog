<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\SprintTasks;

use DateTimeImmutable;
use Jp\Tasklog\Domain\Sprints\SprintId;
use Jp\Tasklog\Domain\Tasks\TaskId;
use function max;
use function min;

final class SprintTask
{
    private(set) readonly SprintTaskId $id;
    private(set) readonly SprintId $sprintId;
    private(set) readonly TaskId $taskId;

    private(set) int $pointsEstimated {
        set(int $pointsEstimated) => max(0, min($pointsEstimated, 255));
    }

    private(set) int $pointsEarned {
        set(int $pointsEarned) => max(0, min($pointsEarned, 255));
    }

    private(set) bool $isExtra;
    private(set) ?DateTimeImmutable $dateCompleted;

    private(set) string $notesBefore;
    private(set) string $notesAfter;

    public function __construct(
        SprintTaskId $id,
        SprintId $sprintId,
        TaskId $taskId,
        int $pointsEstimated,
        int $pointsEarned,
        bool $isExtra,
        ?DateTimeImmutable $dateCompleted,
        string $notesBefore,
        string $notesAfter,
    ) {
        $this->id = $id;
        $this->sprintId = $sprintId;
        $this->taskId = $taskId;
        $this->pointsEstimated = $pointsEstimated;
        $this->pointsEarned = $pointsEarned;
        $this->isExtra = $isExtra;
        $this->dateCompleted = $dateCompleted;
        $this->notesBefore = $notesBefore;
        $this->notesAfter = $notesAfter;
    }
}
