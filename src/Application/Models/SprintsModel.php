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
                'begin' => $sprint->begin->format('F j, Y'),
                'end' => $sprint->end->format('F j, Y'),
                'pointsEstimated' => 0,
                'pointsEarned' => 0,
                'notesBefore' => $sprint->notesBefore,
                'notesAfter' => $sprint->notesAfter,
            ];
        }
    }
}
