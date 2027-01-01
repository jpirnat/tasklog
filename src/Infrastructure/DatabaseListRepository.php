<?php
declare(strict_types=1);

namespace Jp\Tasklog\Infrastructure;

use Jp\Tasklog\Domain\Lists\ListId;
use Jp\Tasklog\Domain\Lists\ListNotFoundException;
use Jp\Tasklog\Domain\Lists\ListRepositoryInterface;
use Jp\Tasklog\Domain\Lists\TaskList;
use Jp\Tasklog\Domain\Projects\ProjectId;
use PDO;

final readonly class DatabaseListRepository implements ListRepositoryInterface
{
    public function __construct(
        private PDO $db,
    ) {}

    private function fromRecord(array $result): TaskList
    {
        return new TaskList(
            new ListId($result['id']),
            new ProjectId($result['project_id']),
            $result['name'],
            $result['category'],
            $result['position_in_project'],
            (bool) $result['is_active'],
        );
    }

    /**
     * Get a list by its id.
     *
     * @throws ListNotFoundException if no list exists with this id.
     */
    public function getById(ListId $listId): TaskList
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `lists`
            WHERE `id` = :list_id
            LIMIT 1'
        );
        $stmt->bindValue('list_id', $listId->value, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            throw new ListNotFoundException("No list exists with id $listId->value.");
        }

        return $this->fromRecord($result);
    }

    /**
     * Get this project's lists.
     *
     * @return TaskList[] Indexed by id. Ordered by position in project.
     */
    public function getByProject(ProjectId $projectId): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `lists`
            WHERE `project_id` = :project_id
            ORDER BY
                `position_in_project`,
                `id`'
        );
        $stmt->bindValue(':project_id', $projectId->value, PDO::PARAM_INT);
        $stmt->execute();

        $lists = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $lists[$result['id']] = $this->fromRecord($result);
        }

        return $lists;
    }

    /**
     * Get lists for the board page.
     *
     * @return TaskList[] Indexed by id. Ordered by project id, then position in project.
     */
    public function getForBoard(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `lists`
            WHERE `project_id` IN (
                SELECT
                    `id`
                FROM `projects`
                WHERE `is_active` = 1
            )
            AND `is_active` = 1
            ORDER BY
                `project_id`,
                `position_in_project`,
                `id`'
        );
        $stmt->execute();

        $lists = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $lists[$result['id']] = $this->fromRecord($result);
        }

        return $lists;
    }

    /**
     * Get all lists.
     *
     * @return TaskList[] Indexed by id. Ordered by project id, then position in project.
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `lists`
            ORDER BY
                `project_id`,
                `position_in_project`,
                `id`'
        );
        $stmt->execute();

        $lists = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $lists[$result['id']] = $this->fromRecord($result);
        }

        return $lists;
    }

    /**
     * Save a list.
     */
    public function save(TaskList $list): void
    {
        if ($list->id->isNew) {
            $this->create($list);
        } else {
            $this->update($list);
        }
    }

    private function create(TaskList $list): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO `lists` (
                `project_id`,
                `name`,
                `category`,
                `position_in_project`
            ) VALUES (
                :project_id,
                :name,
                :category,
                :position_in_project
            )'
        );
        $stmt->bindValue(':project_id', $list->projectId->value, PDO::PARAM_INT);
        $stmt->bindValue(':name', $list->name);
        $stmt->bindValue(':category', $list->category);
        $stmt->bindValue(':position_in_project', $list->positionInProject, PDO::PARAM_INT);
        $stmt->execute();

        /** @noinspection PhpUnhandledExceptionInspection */
        $list->id->set(
            (int) $this->db->lastInsertId()
        );
    }

    private function update(TaskList $list): void
    {
        $stmt = $this->db->prepare(
            'UPDATE `lists` SET
                `project_id` = :project_id,
                `name` = :name,
                `category` = :category,
                `position_in_project` = :position_in_project
            WHERE `id` = :list_id'
        );
        $stmt->bindValue(':project_id', $list->projectId->value, PDO::PARAM_INT);
        $stmt->bindValue(':name', $list->name);
        $stmt->bindValue(':category', $list->category);
        $stmt->bindValue(':position_in_project', $list->positionInProject, PDO::PARAM_INT);
        $stmt->bindValue(':list_id', $list->id->value, PDO::PARAM_INT);
        $stmt->execute();
    }
}
