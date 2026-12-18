<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\SprintVelocities;

use Jp\Tasklog\Domain\Sprints\SprintId;

final class SprintVelocity
{
    private(set) readonly SprintId $sprintId;

    private(set) int $pointsEstimated {
        set(int $pointsEstimated) => max(0, $pointsEstimated);
    }

    private(set) int $pointsEarned {
        set(int $pointsEarned) => max(0, $pointsEarned);
    }

    public function __construct(
        SprintId $sprintId,
        int $pointsEstimated,
        int $pointsEarned,
    ) {
        $this->sprintId = $sprintId;
        $this->pointsEstimated = $pointsEstimated;
        $this->pointsEarned = $pointsEarned;
    }
}
