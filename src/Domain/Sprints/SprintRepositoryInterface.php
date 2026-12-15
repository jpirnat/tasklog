<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\Sprints;

interface SprintRepositoryInterface
{
    /**
     * Get a sprint by its id.
     *
     * @throws SprintNotFoundException if no sprint exists with this id.
     */
    public function getById(SprintId $sprintId): Sprint;

    /**
     * Save a sprint.
     */
    public function save(Sprint $sprint): void;
}
