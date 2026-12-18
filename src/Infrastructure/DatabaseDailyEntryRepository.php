<?php
declare(strict_types=1);

namespace Jp\Tasklog\Infrastructure;

use DateTimeImmutable;
use Jp\Tasklog\Domain\DailyEntries\DailyEntry;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryId;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryNotFoundException;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryRepositoryInterface;
use Jp\Tasklog\Domain\Sprints\SprintId;
use Jp\Tasklog\Domain\Tasks\TaskId;
use PDO;

final readonly class DatabaseDailyEntryRepository implements DailyEntryRepositoryInterface
{
    public function __construct(
        private PDO $db,
    ) {}

    private function fromRecord(array $result): DailyEntry
    {
        return new DailyEntry(
            new DailyEntryId($result['id']),
            new DateTimeImmutable($result['date']),
            $result['sprint_id'] ? new SprintId($result['sprint_id']) : null,
            $result['task_id'] ? new TaskId($result['task_id']) : null,
            $result['project'],
            $result['category'],
            $result['description'],
        );
    }

    /**
     * Get a daily entry by its id.
     *
     * @throws DailyEntryNotFoundException if no daily entry exists with this id.
     */
    public function getById(DailyEntryId $entryId): DailyEntry
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `daily_entries`
            WHERE `id` = :entry_id
            LIMIT 1'
        );
        $stmt->bindValue(':entry_id', $entryId->value, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            throw new DailyEntryNotFoundException("No daily entry exists with id $entryId->value.");
        }

        return $this->fromRecord($result);
    }

    /**
     * Get all daily entries.
     *
     * @return DailyEntry[] Indexed by id. Ordered by date desc.
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `daily_entries`
            ORDER BY
                `date` DESC,
                `id`'
        );
        $stmt->execute();

        $entries = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $entries[$result['id']] = $this->fromRecord($result);
        }

        return $entries;
    }

    /**
     * Save a daily entry.
     */
    public function save(DailyEntry $entry): void
    {
        if ($entry->id->isNew) {
            $this->create($entry);
        } else {
            $this->update($entry);
        }
    }

    private function create(DailyEntry $entry): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO `daily_entries` (
                `date`,
                `sprint_id`,
                `task_id`,
                `project`,
                `category`,
                `description`
            ) VALUES (
                :date,
                :sprint_id,
                :task_id,
                :project,
                :category,
                :description
            )'
        );
        $stmt->bindValue(':date', $entry->date->format('Y-m-d'));
        $stmt->bindValue(':sprint_id', $entry->sprintId?->value, PDO::PARAM_INT);
        $stmt->bindValue(':task_id', $entry->taskId?->value, PDO::PARAM_INT);
        $stmt->bindValue(':project', $entry->project);
        $stmt->bindValue(':category', $entry->category);
        $stmt->bindValue(':description', $entry->description);
        $stmt->execute();

        /** @noinspection PhpUnhandledExceptionInspection */
        $entry->id->set(
            (int) $this->db->lastInsertId()
        );
    }

    private function update(DailyEntry $entry): void
    {
        $stmt = $this->db->prepare(
            'UPDATE `daily_entries` SET
                `date` = :date,
                `sprint_id` = :sprint_id,
                `task_id` = :task_id,
                `project` = :project,
                `category` = :category,
                `description` = :description
            WHERE `id` = :entry_id'
        );
        $stmt->bindValue(':date', $entry->date->format('Y-m-d'));
        $stmt->bindValue(':sprint_id', $entry->sprintId?->value, PDO::PARAM_INT);
        $stmt->bindValue(':task_id', $entry->taskId?->value, PDO::PARAM_INT);
        $stmt->bindValue(':project', $entry->project);
        $stmt->bindValue(':category', $entry->category);
        $stmt->bindValue(':description', $entry->description);
        $stmt->bindValue(':entry_id', $entry->id->value, PDO::PARAM_INT);
        $stmt->execute();
    }
}
