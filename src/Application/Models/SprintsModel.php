<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use DateTimeImmutable;
use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;

final class SprintsModel
{
    private(set) array $sprints = [];
    private(set) string $defaultBegin = '';
    private(set) string $defaultEnd = '';

    public function __construct(
        private readonly SprintRepositoryInterface $sprintRepository,
    ) {}

    /**
     * Set data for the sprints page.
     */
    public function setData(): void
    {
        $this->sprints = [];
        $this->defaultBegin = '';
        $this->defaultEnd = '';

        $sprints = $this->sprintRepository->getAll();
        $defaultBegin = new DateTimeImmutable('today');

        foreach ($sprints as $sprint) {
            $this->sprints[] = [
                'id' => $sprint->id->value,
                'beginValue' => $sprint->begin->format('Y-m-d'),
                'beginText' => $sprint->begin->format('F j, Y'),
                'endValue' => $sprint->end->format('Y-m-d'),
                'endText' => $sprint->end->format('F j, Y'),
                'pointsEstimated' => 0,
                'pointsEarned' => 0,
                'notesBeforeMd' => $sprint->notesBeforeMd,
                'notesAfterMd' => $sprint->notesAfterMd,
            ];

            if ($defaultBegin < $sprint->end->modify('+1 day')) {
                $defaultBegin = $sprint->end->modify('+1 day');
            }
        }

        $this->defaultBegin = $defaultBegin->format('Y-m-d');

        $defaultEnd = $defaultBegin->modify('+13 days');
        $this->defaultEnd = $defaultEnd->format('Y-m-d');
    }
}
