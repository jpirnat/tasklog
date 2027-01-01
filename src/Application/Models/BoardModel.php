<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Lists\ListRepositoryInterface;
use Jp\Tasklog\Domain\Projects\ProjectRepositoryInterface;
use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;

final class BoardModel
{
    private(set) array $projects = [];

    public function __construct(
        private readonly ProjectRepositoryInterface $projectRepository,
        private readonly ListRepositoryInterface $listRepository,
        private readonly TaskRepositoryInterface $taskRepository,
    ) {}

    /**
     * Set data for the board page.
     */
    public function setData(): void
    {
        $this->projects = [];

        $projects = $this->projectRepository->getForBoard();
        $lists = $this->listRepository->getForBoard();
        $tasks = $this->taskRepository->getForBoard();

        foreach ($tasks as $task) {
            $listTasks[$task->listId->value][] = [
                'id' => $task->id->value,
                'description' => $task->description,
                'pointsEstimated' => $task->pointsEstimated,
            ];
        }

        foreach ($lists as $list) {
            $projectLists[$list->projectId->value][] = [
                'id' => $list->id->value,
                'name' => $list->name,
                'tasks' => $listTasks[$list->id->value] ?? [],
            ];
        }

        foreach ($projects as $project) {
            $this->projects[] = [
                'id' => $project->id->value,
                'name' => $project->name,
                'lists' => $projectLists[$project->id->value] ?? [],
            ];
        }
    }
}
