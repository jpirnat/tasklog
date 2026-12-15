<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\Tasks;

use DateTimeImmutable;

final class Task
{
    private(set) readonly TaskId $id;

    private(set) string $project {
        set(string $project) => mb_substr($project, 0, 255);
    }

    private(set) string $category {
        set(string $category) => mb_substr($category, 0, 255);
    }

    private(set) string $name {
        set(string $name) => mb_substr($name, 0, 255);
    }

    private(set) int $pointsEstimated {
        set(int $pointsEstimated) => max(0, min($pointsEstimated, 255));
    }

    private(set) string $notes;
    private(set) readonly DateTimeImmutable $dateAdded;
    private(set) ?DateTimeImmutable $dateCompleted;
    private(set) ?DateTimeImmutable $dateRejected;

    public function __construct(
        TaskId $id,
        string $project,
        string $category,
        string $name,
        int $pointsEstimated,
        string $notes,
        DateTimeImmutable $dateAdded,
        ?DateTimeImmutable $dateCompleted,
        ?DateTimeImmutable $dateRejected,
    ) {
        $this->id = $id;
        $this->project = $project;
        $this->category = $category;
        $this->name = $name;
        $this->pointsEstimated = $pointsEstimated;
        $this->notes = $notes;
        $this->dateAdded = $dateAdded;
        $this->dateCompleted = $dateCompleted;
        $this->dateRejected = $dateRejected;
    }
}
