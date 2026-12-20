<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface;

final class SprintTasksModel
{
    private(set) array $sprintTasks = [];

    public function __construct(
        private readonly SprintTaskRepositoryInterface $sprintTaskRepository,
        private readonly SprintRepositoryInterface $sprintRepository,
    ) {}

    /**
     * Set data for the sprint tasks page.
     */
    public function setData(): void
    {
        $this->sprintTasks = [];

        $sprintTasks = $this->sprintTaskRepository->getAll();
        $sprints = $this->sprintRepository->getAll();

        foreach ($sprintTasks as $sprintTask) {
            $sprint = $sprints[$sprintTask->sprintId->value];

            $this->sprintTasks[] = [
                'id' => $sprintTask->id->value,
                'sprintId' => $sprintTask->sprintId->value,
                'sprintBeginText' => $sprint->begin->format('F j, Y'),
                'sprintEndText' => $sprint->end->format('F j, Y'),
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
