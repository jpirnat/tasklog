<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface;

final class SprintTasksModel
{
    private(set) array $sprintTasks = [];
    private(set) array $sprints = [];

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
        $this->sprints = [];

        $sprintTasks = $this->sprintTaskRepository->getAll();
        $sprints = $this->sprintRepository->getAll();

        foreach ($sprintTasks as $sprintTask) {
            $sprint = $sprints[$sprintTask->sprintId->value];

            $this->sprintTasks[] = [
                'id' => $sprintTask->id->value,
                'sprintId' => $sprintTask->sprintId->value,
                'sprintBeginText' => $sprint->beginText,
                'sprintEndText' => $sprint->endText,
                'project' => $sprintTask->project,
                'category' => $sprintTask->category,
                'description' => $sprintTask->description,
                'pointsEstimated' => $sprintTask->pointsEstimated,
                'pointsEarned' => $sprintTask->pointsEarned,
                'isExtra' => $sprintTask->isExtra,
                'dateCompletedValue' => $sprintTask->dateCompletedValue,
                'dateCompletedText' => $sprintTask->dateCompletedText,
                'notesBeforeMd' => $sprintTask->notesBeforeMd,
                'notesAfterMd' => $sprintTask->notesAfterMd,
            ];
        }

        foreach ($sprints as $sprint) {
            $this->sprints[] = [
                'id' => $sprint->id->value,
                'beginText' => $sprint->beginText,
                'endText' => $sprint->endText,
                'isAvailable' => $sprint->isAvailable,
            ];
        }
    }
}
