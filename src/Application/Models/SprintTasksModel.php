<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface;

final class SprintTasksModel
{
    private(set) array $sprintTasks = [];

    public function __construct(
        private readonly SprintTaskRepositoryInterface $sprintTaskRepository,
    ) {}

    /**
     * Set data for the sprint tasks page.
     */
    public function setData(): void
    {
        $this->sprintTasks = [];

        $sprintTasks = $this->sprintTaskRepository->getAll();
        foreach ($sprintTasks as $sprintTask) {
            $this->sprintTasks[] = [
                'id' => $sprintTask->id->value,
                'sprintId' => $sprintTask->sprintId->value,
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
