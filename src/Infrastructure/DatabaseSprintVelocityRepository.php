<?php
declare(strict_types=1);

namespace Jp\Tasklog\Infrastructure;

use Jp\Tasklog\Domain\Sprints\SprintId;
use Jp\Tasklog\Domain\SprintVelocities\SprintVelocity;
use Jp\Tasklog\Domain\SprintVelocities\SprintVelocityRepositoryInterface;
use PDO;

final readonly class DatabaseSprintVelocityRepository implements SprintVelocityRepositoryInterface
{
    public function __construct(
        private PDO $db,
    ) {}

    private function fromRecord(array $result): SprintVelocity
    {
        return new SprintVelocity(
            new SprintId($result['sprint_id']),
            (int) $result['points_estimated'],
            (int) $result['points_earned'],
        );
    }

    /**
     * Get this sprint's velocity.
     */
    public function getBySprint(SprintId $sprintId): SprintVelocity
    {
        $stmt = $this->db->prepare(
            'SELECT
                `sprint_id`,
                SUM(`points_estimated`) AS `points_estimated`,
                SUM(`points_earned`) AS `points_earned`
            FROM `sprint_tasks`
            WHERE `sprint_id` = :sprint_id
            GROUP BY `sprint_id`'
        );
        $stmt->bindValue(':sprint_id', $sprintId->value, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return new SprintVelocity($sprintId, 0, 0);
        }

        return $this->fromRecord($result);
    }

    /**
     * Get all sprint velocities.
     *
     * @return SprintVelocity[] Indexed by id. Ordered by id.
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                `sprint_id`,
                SUM(`points_estimated`) AS `points_estimated`,
                SUM(`points_earned`) AS `points_earned`
            FROM `sprint_tasks`
            GROUP BY `sprint_id`'
        );
        $stmt->execute();

        $velocities = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $velocities[$result['sprint_id']] = $this->fromRecord($result);
        }

        return $velocities;
    }
}
