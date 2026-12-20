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
     * Get available sprints.
     *
     * @return Sprint[] Indexed by id. Ordered by begin desc.
     */
    public function getAvailable(): array;

    /**
     * Get all sprints.
     *
     * @return Sprint[] Indexed by id. Ordered by begin desc.
     */
    public function getAll(): array;

    /**
     * Save a sprint.
     */
    public function save(Sprint $sprint): void;
}
