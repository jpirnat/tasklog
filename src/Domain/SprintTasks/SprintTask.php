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
    public SprintId $sprintId;
    private(set) readonly TaskId $taskId;

    public int $pointsEstimated {
        set(int $pointsEstimated) => max(0, min($pointsEstimated, 255));
    }

    public int $pointsEarned {
        set(int $pointsEarned) => max(0, min($pointsEarned, 255));
    }

    public bool $isExtra;
    public ?DateTimeImmutable $dateCompleted;

    public string $notesBeforeMd;
    public string $notesAfterMd;

    public function __construct(
        SprintTaskId $id,
        SprintId $sprintId,
        TaskId $taskId,
        int $pointsEstimated,
        int $pointsEarned,
        bool $isExtra,
        ?DateTimeImmutable $dateCompleted,
        string $notesBeforeMd,
        string $notesAfterMd,
    ) {
        $this->id = $id;
        $this->sprintId = $sprintId;
        $this->taskId = $taskId;
        $this->pointsEstimated = $pointsEstimated;
        $this->pointsEarned = $pointsEarned;
        $this->isExtra = $isExtra;
        $this->dateCompleted = $dateCompleted;
        $this->notesBeforeMd = $notesBeforeMd;
        $this->notesAfterMd = $notesAfterMd;
    }
}
