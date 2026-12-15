<?php

declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;

final class SprintsModel
{
    private(set) array $sprints = [];

    public function __construct(
        private readonly SprintRepositoryInterface $sprintRepository,
    ) {}

    /**
     * Set data for the sprints page.
     */
    public function setData(): void
    {
        $this->sprints = [];

        $sprints = $this->sprintRepository->getAll();
        foreach ($sprints as $sprint) {
            $this->sprints[] = [
                'id' => $sprint->id->value,
                'beginValue' => $sprint->begin->format('Y-m-d'),
                'beginText' => $sprint->begin->format('F j, Y'),
                'endValue' => $sprint->end->format('Y-m-d'),
                'endText' => $sprint->end->format('F j, Y'),
                'pointsEstimated' => 0,
                'pointsEarned' => 0,
                'notesBefore' => $sprint->notesBefore,
                'notesAfter' => $sprint->notesAfter,
            ];
        }
    }
}
