<?php
declare(strict_types=1);

namespace Jp\Tasklog\Infrastructure;

use DateTimeImmutable;
use Jp\Tasklog\Domain\Sprints\Sprint;
use Jp\Tasklog\Domain\Sprints\SprintId;
use Jp\Tasklog\Domain\Sprints\SprintNotFoundException;
use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;
use PDO;

final readonly class DatabaseSprintRepository implements SprintRepositoryInterface
{
    public function __construct(
        private PDO $db,
    ) {}

    private function fromRecord(array $result): Sprint
    {
        return new Sprint(
            new SprintId($result['id']),
            new DateTimeImmutable($result['begin']),
            new DateTimeImmutable($result['end']),
            $result['notes_before_md'],
            $result['notes_after_md'],
        );
    }

    /**
     * Get a sprint by its id.
     *
     * @throws SprintNotFoundException if no sprint exists with this id.
     */
    public function getById(SprintId $sprintId): Sprint
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `sprints`
            WHERE `id` = :sprint_id
            LIMIT 1'
        );
        $stmt->bindValue(':sprint_id', $sprintId->value, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            throw new SprintNotFoundException("No sprint exists with id $sprintId->value.");
        }

        return $this->fromRecord($result);
    }

    /**
     * Get available sprints.
     *
     * @return Sprint[] Indexed by id. Ordered by begin desc.
     */
    public function getAvailable(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `sprints`
            WHERE CURDATE() < `end`
            ORDER BY `begin` DESC'
        );
        $stmt->execute();

        $sprints = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $sprints[$result['id']] = $this->fromRecord($result);
        }

        return $sprints;
    }

    /**
     * Get all sprints.
     *
     * @return Sprint[] Indexed by id. Ordered by begin desc.
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `sprints`
            ORDER BY `begin` DESC'
        );
        $stmt->execute();

        $sprints = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $sprints[$result['id']] = $this->fromRecord($result);
        }

        return $sprints;
    }

    /**
     * Save a sprint.
     */
    public function save(Sprint $sprint): void
    {
        if ($sprint->id->isNew) {
            $this->create($sprint);
        } else {
            $this->update($sprint);
        }
    }

    private function create(Sprint $sprint): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO `sprints` (
                `begin`,
                `end`,
                `notes_before_md`,
                `notes_after_md`
            ) VALUES (
                :begin,
                :end,
                :notes_before_md,
                :notes_after_md
            )'
        );
        $stmt->bindValue(':begin', $sprint->beginValue);
        $stmt->bindValue(':end', $sprint->endValue);
        $stmt->bindValue(':notes_before_md', $sprint->notesBeforeMd);
        $stmt->bindValue(':notes_after_md', $sprint->notesAfterMd);
        $stmt->execute();

        /** @noinspection PhpUnhandledExceptionInspection */
        $sprint->id->set(
            (int) $this->db->lastInsertId()
        );
    }

    private function update(Sprint $sprint): void
    {
        $stmt = $this->db->prepare(
            'UPDATE `sprints` SET
                `begin` = :begin,
                `end` = :end,
                `notes_before_md` = :notes_before_md,
                `notes_after_md` = :notes_after_md
            WHERE `id` = :sprint_id'
        );
        $stmt->bindValue(':begin', $sprint->beginValue);
        $stmt->bindValue(':end', $sprint->endValue);
        $stmt->bindValue(':notes_before_md', $sprint->notesBeforeMd);
        $stmt->bindValue(':notes_after_md', $sprint->notesAfterMd);
        $stmt->bindValue(':sprint_id', $sprint->id->value, PDO::PARAM_INT);
        $stmt->execute();
    }
}
