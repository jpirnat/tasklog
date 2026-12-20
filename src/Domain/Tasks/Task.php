<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\Tasks;

use DateTimeImmutable;
use function max;
use function mb_substr;
use function mb_trim;
use function min;

final class Task
{
    private(set) readonly TaskId $id;

    public string $project {
        set(string $project) => mb_substr(mb_trim($project), 0, 255);
    }

    public string $category {
        set(string $category) => mb_substr(mb_trim($category), 0, 255);
    }

    public string $description {
        set(string $description) => mb_substr(mb_trim($description), 0, 255);
    }

    public int $pointsEstimated {
        set(int $pointsEstimated) => max(0, min($pointsEstimated, 255));
    }

    public string $notesMd;
    private(set) readonly DateTimeImmutable $dateAdded;
    private(set) ?DateTimeImmutable $dateCompleted;
    private(set) ?DateTimeImmutable $dateRejected;

    public function __construct(
        TaskId $id,
        string $project,
        string $category,
        string $description,
        int $pointsEstimated,
        string $notesMd,
        DateTimeImmutable $dateAdded,
        ?DateTimeImmutable $dateCompleted,
        ?DateTimeImmutable $dateRejected,
    ) {
        $this->id = $id;
        $this->project = $project;
        $this->category = $category;
        $this->description = $description;
        $this->pointsEstimated = $pointsEstimated;
        $this->notesMd = $notesMd;
        $this->dateAdded = $dateAdded;
        $this->dateCompleted = $dateCompleted;
        $this->dateRejected = $dateRejected;
    }

    public string $dateAddedValue {
        get => $this->dateAdded->format('Y-m-d');
    }

    public string $dateAddedText {
        get => $this->dateAdded->format('F j, Y');
    }

    public string $dateCompletedValue {
        get => $this->dateCompleted?->format('Y-m-d') ?? '';
    }

    public string $dateCompletedText {
        get => $this->dateCompleted?->format('F j, Y') ?? '';
    }

    public string $dateRejectedValue {
        get => $this->dateRejected?->format('Y-m-d') ?? '';
    }

    public string $dateRejectedText {
        get => $this->dateRejected?->format('F j, Y') ?? '';
    }
}
