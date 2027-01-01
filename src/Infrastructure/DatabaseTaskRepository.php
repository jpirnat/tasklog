<?php
declare(strict_types=1);

namespace Jp\Tasklog\Infrastructure;

use DateTimeImmutable;
use Jp\Tasklog\Domain\Lists\ListId;
use Jp\Tasklog\Domain\Tasks\Task;
use Jp\Tasklog\Domain\Tasks\TaskId;
use Jp\Tasklog\Domain\Tasks\TaskNotFoundException;
use Jp\Tasklog\Domain\Tasks\TaskRepositoryInterface;
use PDO;

final readonly class DatabaseTaskRepository implements TaskRepositoryInterface
{
    public function __construct(
        private PDO $db,
    ) {}

    private function fromRecord(array $result): Task
    {
        return new Task(
            new TaskId($result['id']),
            new ListId($result['list_id']),
            $result['position_in_list'],
            $result['project'],
            $result['category'],
            $result['description'],
            $result['points_estimated'],
            $result['notes_md'],
            new DateTimeImmutable($result['date_added']),
            $result['date_completed'] !== null
                ? new DateTimeImmutable($result['date_completed'])
                : null,
            $result['date_rejected'] !== null
                ? new DateTimeImmutable($result['date_rejected'])
                : null,
        );
    }

    /**
     * Get a task by its id.
     *
     * @throws TaskNotFoundException if no task exists with this id.
     */
    public function getById(TaskId $taskId): Task
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `tasks`
            WHERE `id` = :task_id
            LIMIT 1'
        );
        $stmt->bindValue('task_id', $taskId->value, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            throw new TaskNotFoundException("No task exists with id $taskId->value.");
        }

        return $this->fromRecord($result);
    }

    /**
     * Get tasks for the board page.
     *
     * @return Task[] Indexed by id. Ordered by list id, then position in list.
     */
    public function getForBoard(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `tasks`
            WHERE `list_id` IN (
                SELECT
                    `id`
                FROM `lists`
                WHERE `project_id` IN (
                    SELECT
                        `id`
                    FROM `projects`
                    WHERE `is_active` = 1
                )
                AND `is_active` = 1
            )
            AND `date_completed` IS NULL
            AND `date_rejected` IS NULL
            ORDER BY
                `list_id`,
                `position_in_list`,
                `id`'
        );
        $stmt->execute();

        $tasks = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tasks[$result['id']] = $this->fromRecord($result);
        }

        return $tasks;
    }

    /**
     * Get unscheduled tasks.
     *
     * @return Task[] Indexed by id. Ordered by date added desc.
     */
    public function getUnscheduled(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `tasks`
            WHERE `id` NOT IN (
                SELECT DISTINCT
                    `task_id`
                FROM `sprint_tasks`
            )
            AND `date_completed` IS NULL
            AND `date_rejected` IS NULL
            ORDER BY
                `date_added` DESC,
                `id`'
        );
        $stmt->execute();

        $tasks = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tasks[$result['id']] = $this->fromRecord($result);
        }

        return $tasks;
    }

    /**
     * Get completed tasks.
     *
     * @return Task[] Indexed by id. Ordered by date completed desc.
     */
    public function getCompleted(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `tasks`
            WHERE `date_completed` IS NOT NULL
            ORDER BY
                `date_completed` DESC,
                `id`'
        );
        $stmt->execute();

        $tasks = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tasks[$result['id']] = $this->fromRecord($result);
        }

        return $tasks;
    }

    /**
     * Get rejected tasks.
     *
     * @return Task[] Indexed by id. Ordered by date rejected desc.
     */
    public function getRejected(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `tasks`
            WHERE `date_rejected` IS NOT NULL
            ORDER BY
                `date_rejected` DESC,
                `id`'
        );
        $stmt->execute();

        $tasks = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tasks[$result['id']] = $this->fromRecord($result);
        }

        return $tasks;
    }

    /**
     * Get all tasks.
     *
     * @return Task[] Indexed by id. Ordered by date added desc.
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `tasks`
            ORDER BY
                `date_added` DESC,
                `id`'
        );
        $stmt->execute();

        $tasks = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tasks[$result['id']] = $this->fromRecord($result);
        }

        return $tasks;
    }

    /**
     * Save a task.
     */
    public function save(Task $task): void
    {
        if ($task->id->isNew) {
            $this->create($task);
        } else {
            $this->update($task);
        }
    }

    private function create(Task $task): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO `tasks` (
                `list_id`,
                `position_in_list`,
                `project`,
                `category`,
                `description`,
                `points_estimated`,
                `notes_md`,
                `date_added`,
                `date_completed`,
                `date_rejected`
            ) VALUES (
                :list_id,
                :position_in_list,
                :project,
                :category,
                :description,
                :points_estimated,
                :notes_md,
                :date_added,
                :date_completed,
                :date_rejected
            )'
        );
        $stmt->bindValue(':list_id', $task->listId->value, PDO::PARAM_INT);
        $stmt->bindValue(':position_in_list', $task->positionInList, PDO::PARAM_INT);
        $stmt->bindValue(':project', $task->project);
        $stmt->bindValue(':category', $task->category);
        $stmt->bindValue(':description', $task->description);
        $stmt->bindValue(':points_estimated', $task->pointsEstimated, PDO::PARAM_INT);
        $stmt->bindValue(':notes_md', $task->notesMd);
        $stmt->bindValue(':date_added', $task->dateAdded->format('Y-m-d'));
        $stmt->bindValue(':date_completed', $task->dateCompleted?->format('Y-m-d'));
        $stmt->bindValue(':date_rejected', $task->dateRejected?->format('Y-m-d'));
        $stmt->execute();

        /** @noinspection PhpUnhandledExceptionInspection */
        $task->id->set(
            (int) $this->db->lastInsertId()
        );
    }

    private function update(Task $task): void
    {
        $stmt = $this->db->prepare(
            'UPDATE `tasks` SET
                `list_id` = :list_id,
                `position_in_list` = :position_in_list,
                `project` = :project,
                `category` = :category,
                `description` = :description,
                `points_estimated` = :points_estimated,
                `notes_md` = :notes_md,
                `date_added` = :date_added,
                `date_completed` = :date_completed,
                `date_rejected` = :date_rejected
            WHERE `id` = :task_id'
        );
        $stmt->bindValue(':list_id', $task->listId->value, PDO::PARAM_INT);
        $stmt->bindValue(':position_in_list', $task->positionInList, PDO::PARAM_INT);
        $stmt->bindValue(':project', $task->project);
        $stmt->bindValue(':category', $task->category);
        $stmt->bindValue(':description', $task->description);
        $stmt->bindValue(':points_estimated', $task->pointsEstimated, PDO::PARAM_INT);
        $stmt->bindValue(':notes_md', $task->notesMd);
        $stmt->bindValue(':date_added', $task->dateAdded->format('Y-m-d'));
        $stmt->bindValue(':date_completed', $task->dateCompleted?->format('Y-m-d'));
        $stmt->bindValue(':date_rejected', $task->dateRejected?->format('Y-m-d'));
        $stmt->bindValue(':task_id', $task->id->value, PDO::PARAM_INT);
        $stmt->execute();
    }
}
