<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\Projects;

interface ProjectRepositoryInterface
{
    /**
     * Get a project by its id.
     *
     * @throws ProjectNotFoundException if no project exists with this id.
     */
    public function getById(ProjectId $projectId): Project;

    /**
     * Get projects for the board page.
     *
     * @return Project[] Indexed by id. Ordered by position on board.
     */
    public function getForBoard(): array;

    /**
     * Get all projects.
     *
     * @return Project[] Indexed by id. Ordered by position on board.
     */
    public function getAll(): array;

    /**
     * Save a project.
     */
    public function save(Project $project): void;
}
