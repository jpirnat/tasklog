<?php
declare(strict_types=1);

namespace Jp\Tasklog\Infrastructure;

use DateTimeImmutable;
use Jp\Tasklog\Domain\SprintTasks\SprintTask;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskId;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskNotFoundException;
use Jp\Tasklog\Domain\SprintTasks\SprintTaskRepositoryInterface;
use Jp\Tasklog\Domain\Sprints\SprintId;
use Jp\Tasklog\Domain\Tasks\TaskId;
use PDO;

final readonly class DatabaseSprintTaskRepository implements SprintTaskRepositoryInterface
{
    public function __construct(
        private PDO $db,
    ) {}

    private function fromRecord(array $result): SprintTask
    {
        return new SprintTask(
            new SprintTaskId($result['id']),
            new SprintId($result['sprint_id']),
            new TaskId($result['task_id']),
            $result['project'],
            $result['category'],
            $result['description'],
            $result['points_estimated'],
            $result['points_earned'],
            (bool) $result['is_extra'],
            $result['date_completed'] !== null
                ? new DateTimeImmutable($result['date_completed'])
                : null,
            $result['notes_before_md'],
            $result['notes_after_md'],
        );
    }

    /**
     * Get a sprint task by its id.
     *
     * @throws SprintTaskNotFoundException if no sprint task exists with this id.
     */
    public function getById(SprintTaskId $sprintTaskId): SprintTask
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `sprint_tasks`
            WHERE `id` = :sprint_task_id
            LIMIT 1'
        );
        $stmt->bindValue(':sprint_task_id', $sprintTaskId->value, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            throw new SprintTaskNotFoundException("No sprint task exists with id $sprintTaskId->value.");
        }

        return $this->fromRecord($result);
    }

    /**
     * Get a sprint task by sprint and task.
     */
    public function getBySprintAndTask(SprintId $sprintId, TaskId $taskId): ?SprintTask
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `sprint_tasks`
            WHERE `sprint_id` = :sprint_id
                AND `task_id` = :task_id
            LIMIT 1'
        );
        $stmt->bindValue(':sprint_id', $sprintId->value, PDO::PARAM_INT);
        $stmt->bindValue(':task_id', $taskId->value, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return null;
        }

        return $this->fromRecord($result);
    }

    /**
     * Get this sprint's sprint tasks.
     *
     * @return SprintTask[] Indexed by id.
     */
    public function getBySprint(SprintId $sprintId): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `sprint_tasks`
            WHERE `sprint_id` = :sprint_id'
        );
        $stmt->bindValue(':sprint_id', $sprintId->value, PDO::PARAM_INT);
        $stmt->execute();

        $sprintTasks = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $sprintTasks[$result['id']] = $this->fromRecord($result);
        }

        return $sprintTasks;
    }

    /**
     * Get all sprint tasks.
     *
     * @return SprintTask[] Indexed by id. Ordered by sprint desc.
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `sprint_tasks`
            ORDER BY
                `sprint_id` DESC,
                `id`'
        );
        $stmt->execute();

        $sprintTasks = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $sprintTasks[$result['id']] = $this->fromRecord($result);
        }

        return $sprintTasks;
    }

    /**
     * Save a sprint task.
     */
    public function save(SprintTask $sprintTask): void
    {
        if ($sprintTask->id->isNew) {
            $this->create($sprintTask);
        } else {
            $this->update($sprintTask);
        }
    }

    private function create(SprintTask $sprintTask): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO `sprint_tasks` (
                `sprint_id`,
                `task_id`,
                `project`,
                `category`,
                `description`,
                `points_estimated`,
                `points_earned`,
                `is_extra`,
                `date_completed`,
                `notes_before_md`,
                `notes_after_md`
            ) VALUES (
                :sprint_id,
                :task_id,
                :project,
                :category,
                :description,
                :points_estimated,
                :points_earned,
                :is_extra,
                :date_completed,
                :notes_before_md,
                :notes_after_md
            )'
        );
        $stmt->bindValue(':sprint_id', $sprintTask->sprintId->value, PDO::PARAM_INT);
        $stmt->bindValue(':task_id', $sprintTask->taskId->value, PDO::PARAM_INT);
        $stmt->bindValue(':project', $sprintTask->project);
        $stmt->bindValue(':category', $sprintTask->category);
        $stmt->bindValue(':description', $sprintTask->description);
        $stmt->bindValue(':points_estimated', $sprintTask->pointsEstimated, PDO::PARAM_INT);
        $stmt->bindValue(':points_earned', $sprintTask->pointsEarned, PDO::PARAM_INT);
        $stmt->bindValue(':is_extra', $sprintTask->isExtra, PDO::PARAM_BOOL);
        $stmt->bindValue(':date_completed', $sprintTask->dateCompleted?->format('Y-m-d'));
        $stmt->bindValue(':notes_before_md', $sprintTask->notesBeforeMd);
        $stmt->bindValue(':notes_after_md', $sprintTask->notesAfterMd);
        $stmt->execute();

        /** @noinspection PhpUnhandledExceptionInspection */
        $sprintTask->id->set(
            (int) $this->db->lastInsertId()
        );
    }

    private function update(SprintTask $sprintTask): void
    {
        $stmt = $this->db->prepare(
            'UPDATE `sprint_tasks` SET
                `sprint_id` = :sprint_id,
                `project` = :project,
                `category` = :category,
                `description` = :description,
                `points_estimated` = :points_estimated,
                `points_earned` = :points_earned,
                `is_extra` = :is_extra,
                `date_completed` = :date_completed,
                `notes_before_md` = :notes_before_md,
                `notes_after_md` = :notes_after_md
            WHERE `id` = :sprint_task_id'
        );
        $stmt->bindValue(':sprint_id', $sprintTask->sprintId->value, PDO::PARAM_INT);
        $stmt->bindValue(':project', $sprintTask->project);
        $stmt->bindValue(':category', $sprintTask->category);
        $stmt->bindValue(':description', $sprintTask->description);
        $stmt->bindValue(':points_estimated', $sprintTask->pointsEstimated, PDO::PARAM_INT);
        $stmt->bindValue(':points_earned', $sprintTask->pointsEarned, PDO::PARAM_INT);
        $stmt->bindValue(':is_extra', $sprintTask->isExtra, PDO::PARAM_BOOL);
        $stmt->bindValue(':date_completed', $sprintTask->dateCompleted?->format('Y-m-d'));
        $stmt->bindValue(':notes_before_md', $sprintTask->notesBeforeMd);
        $stmt->bindValue(':notes_after_md', $sprintTask->notesAfterMd);
        $stmt->bindValue(':sprint_task_id', $sprintTask->id->value, PDO::PARAM_INT);
        $stmt->execute();
    }
}
