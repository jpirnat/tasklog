<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\SprintTasks;

interface SprintTaskRepositoryInterface
{
    /**
     * Get a sprint task by its id.
     *
     * @throws SprintTaskNotFoundException if no sprint task exists with this id.
     */
    public function getById(SprintTaskId $sprintTaskId): SprintTask;

    /**
     * Save a sprint task.
     */
    public function save(SprintTask $sprintTask): void;
}
