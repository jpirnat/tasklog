<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\SprintVelocities;

use Jp\Tasklog\Domain\Sprints\SprintId;

interface SprintVelocityRepositoryInterface
{
    /**
     * Get this sprint's velocity.
     */
    public function getBySprint(SprintId $sprintId): SprintVelocity;

    /**
     * Get all sprint velocities.
     *
     * @return SprintVelocity[] Indexed by id. Ordered by id.
     */
    public function getAll(): array;
}
