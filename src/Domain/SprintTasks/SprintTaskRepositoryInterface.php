<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\SprintTasks;

use Jp\Tasklog\Domain\Sprints\SprintId;

interface SprintTaskRepositoryInterface
{
    /**
     * Get a sprint task by its id.
     *
     * @throws SprintTaskNotFoundException if no sprint task exists with this id.
     */
    public function getById(SprintTaskId $sprintTaskId): SprintTask;

    /**
     * Get this sprint's sprint tasks.
     *
     * @return SprintTask[] Indexed by id.
     */
    public function getBySprint(SprintId $sprintId): array;

    /**
     * Get all sprint tasks.
     *
     * @return SprintTask[] Indexed by id. Ordered by sprint desc.
     */
    public function getAll(): array;

    /**
     * Save a sprint task.
     */
    public function save(SprintTask $sprintTask): void;
}
