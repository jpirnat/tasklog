<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Sprints\SprintId;
use Jp\Tasklog\Domain\Sprints\SprintNotFoundException;
use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface;
use Jp\Tasklog\Domain\SprintVelocities\SprintVelocityRepositoryInterface;

final class SprintModel
{
    private(set) string $redirect = '';
    private(set) array $sprint = [];
    private(set) array $sprintTasks = [];

    public function __construct(
        private readonly SprintRepositoryInterface $sprintRepository,
        private readonly SprintVelocityRepositoryInterface $velocityRepository,
        private readonly SprintTaskRepositoryInterface $sprintTaskRepository,
    ) {}

    /**
     * Set data for the sprint page.
     */
    public function setData(int $sprintId): void
    {
        $this->redirect = '';
        $this->sprint = [];
        $this->sprintTasks = [];

        if (!$sprintId) {
            $this->redirect = '/sprints';
            return;
        }
        $sprintId = new SprintId($sprintId);
        try {
            $sprint = $this->sprintRepository->getById($sprintId);
        } catch (SprintNotFoundException) {
            $this->redirect = '/sprints';
            return;
        }

        $velocity = $this->velocityRepository->getBySprint($sprint->id);

        $this->sprint = [
            'id' => $sprint->id->value,
            'beginValue' => $sprint->begin->format('Y-m-d'),
            'beginText' => $sprint->begin->format('F j, Y'),
            'endValue' => $sprint->end->format('Y-m-d'),
            'endText' => $sprint->end->format('F j, Y'),
            'pointsEstimated' => $velocity->pointsEstimated,
            'pointsEarned' => $velocity->pointsEarned,
            'notesBeforeMd' => $sprint->notesBeforeMd,
            'notesAfterMd' => $sprint->notesAfterMd,
        ];

        $sprintTasks = $this->sprintTaskRepository->getBySprint($sprint->id);
        foreach ($sprintTasks as $sprintTask) {
            $this->sprintTasks[] = [
                'id' => $sprintTask->id->value,
                'project' => $sprintTask->project,
                'category' => $sprintTask->category,
                'description' => $sprintTask->description,
                'pointsEstimated' => $sprintTask->pointsEstimated,
                'pointsEarned' => $sprintTask->pointsEarned,
                'isExtra' => $sprintTask->isExtra,
                'dateCompletedValue' => $sprintTask->dateCompleted?->format('Y-m-d') ?? '',
                'dateCompletedText' => $sprintTask->dateCompleted?->format('F j, Y') ?? '',
                'notesBeforeMd' => $sprintTask->notesBeforeMd,
                'notesAfterMd' => $sprintTask->notesAfterMd,
            ];
        }
    }
}
