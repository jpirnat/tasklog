<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use DateTimeImmutable;
use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;
use Jp\Tasklog\Domain\SprintVelocities\SprintVelocity;
use Jp\Tasklog\Domain\SprintVelocities\SprintVelocityRepositoryInterface;

final class SprintsModel
{
    private(set) array $sprints = [];
    private(set) string $defaultBegin = '';
    private(set) string $defaultEnd = '';

    public function __construct(
        private readonly SprintRepositoryInterface $sprintRepository,
        private readonly SprintVelocityRepositoryInterface $velocityRepository,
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
        $velocities = $this->velocityRepository->getAll();
        $defaultBegin = new DateTimeImmutable('today');

        foreach ($sprints as $sprint) {
            if (isset($velocities[$sprint->id->value])) {
                $velocity = $velocities[$sprint->id->value];
            } else {
                $velocity = new SprintVelocity($sprint->id, 0, 0);
            }

            $this->sprints[] = [
                'id' => $sprint->id->value,
                'beginValue' => $sprint->beginValue,
                'beginText' => $sprint->beginText,
                'endValue' => $sprint->endValue,
                'endText' => $sprint->endText,
                'pointsEstimated' => $velocity->pointsEstimated,
                'pointsEarned' => $velocity->pointsEarned,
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
