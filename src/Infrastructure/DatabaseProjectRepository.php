<?php
declare(strict_types=1);

namespace Jp\Tasklog\Infrastructure;

use Jp\Tasklog\Domain\Projects\Project;
use Jp\Tasklog\Domain\Projects\ProjectId;
use Jp\Tasklog\Domain\Projects\ProjectNotFoundException;
use Jp\Tasklog\Domain\Projects\ProjectRepositoryInterface;
use PDO;

final readonly class DatabaseProjectRepository implements ProjectRepositoryInterface
{
    public function __construct(
        private PDO $db,
    ) {}

    private function fromRecord(array $result): Project
    {
        return new Project(
            new ProjectId($result['id']),
            $result['identifier'],
            $result['name'],
            $result['position_on_board'],
            (bool) $result['is_active'],
        );
    }

    /**
     * Get a project by its id.
     *
     * @throws ProjectNotFoundException if no project exists with this id.
     */
    public function getById(ProjectId $projectId): Project
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `projects`
            WHERE `id` = :project_id
            LIMIT 1'
        );
        $stmt->bindValue('project_id', $projectId->value, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            throw new ProjectNotFoundException("No project exists with id $projectId->value.");
        }

        return $this->fromRecord($result);
    }

    /**
     * Get projects for the board page.
     *
     * @return Project[] Indexed by id. Ordered by position on board.
     */
    public function getForBoard(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `projects`
            WHERE `is_active` = 1
            ORDER BY
                `position_on_board`,
                `id`'
        );
        $stmt->execute();

        $projects = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $projects[$result['id']] = $this->fromRecord($result);
        }

        return $projects;
    }

    /**
     * Get all projects.
     *
     * @return Project[] Indexed by id. Ordered by position on board.
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                *
            FROM `projects`
            ORDER BY
                `position_on_board`,
                `id`'
        );
        $stmt->execute();

        $projects = [];

        while ($result = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $projects[$result['id']] = $this->fromRecord($result);
        }

        return $projects;
    }

    /**
     * Save a project.
     */
    public function save(Project $project): void
    {
        if ($project->id->isNew) {
            $this->create($project);
        } else {
            $this->update($project);
        }
    }

    private function create(Project $project): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO `projects` (
                `identifier`,
                `name`,
                `position_on_board`
            ) VALUES (
                :identifier,
                :name,
                :position_on_board
            )'
        );
        $stmt->bindValue(':identifier', $project->identifier);
        $stmt->bindValue(':name', $project->name);
        $stmt->bindValue(':position_on_board', $project->positionOnBoard, PDO::PARAM_INT);
        $stmt->execute();

        /** @noinspection PhpUnhandledExceptionInspection */
        $project->id->set(
            (int) $this->db->lastInsertId()
        );
    }

    private function update(Project $project): void
    {
        $stmt = $this->db->prepare(
            'UPDATE `projects` SET
                `identifier` = :identifier,
                `name` = :name,
                `position_on_board` = :position_on_board
            WHERE `id` = :project_id'
        );
        $stmt->bindValue(':identifier', $project->identifier);
        $stmt->bindValue(':name', $project->name);
        $stmt->bindValue(':position_on_board', $project->positionOnBoard, PDO::PARAM_INT);
        $stmt->bindValue(':project_id', $project->id->value, PDO::PARAM_INT);
        $stmt->execute();
    }
}
