<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Projects\Project;
use Jp\Tasklog\Domain\Projects\ProjectId;
use Jp\Tasklog\Domain\Projects\ProjectRepositoryInterface;
use function mb_trim;

final class AddProjectModel
{
    private(set) string $message = '';
    private(set) bool $projectAdded = false;

    public function __construct(
        private readonly ProjectRepositoryInterface $projectRepository,
    ) {}

    /**
     * Add a project.
     */
    public function setData(
        string $identifier,
        string $name,
    ): void {
        $this->message = '';
        $this->projectAdded = false;

        if (!mb_trim($identifier)) {
            $this->message = 'Please enter a project identifier.';
            return;
        }

        if (!mb_trim($name)) {
            $this->message = 'Please enter a project name.';
            return;
        }

        $currentMaxPositionOnBoard = 0;
        foreach ($this->projectRepository->getAll() as $project) {
            $currentMaxPositionOnBoard = max($currentMaxPositionOnBoard, $project->positionOnBoard);
        }

        $project = new Project(
            new ProjectId(),
            $identifier,
            $name,
            $currentMaxPositionOnBoard + 1,
            true,
        );
        $this->projectRepository->save($project);

        $this->projectAdded = true;
    }
}
