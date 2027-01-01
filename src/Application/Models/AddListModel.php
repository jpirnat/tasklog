<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Lists\ListId;
use Jp\Tasklog\Domain\Lists\ListRepositoryInterface;
use Jp\Tasklog\Domain\Lists\TaskList;
use Jp\Tasklog\Domain\Projects\ProjectId;
use Jp\Tasklog\Domain\Projects\ProjectNotFoundException;
use Jp\Tasklog\Domain\Projects\ProjectRepositoryInterface;
use function mb_trim;

final class AddListModel
{
    private(set) string $message = '';
    private(set) bool $listAdded = false;

    public function __construct(
        private readonly ProjectRepositoryInterface $projectRepository,
        private readonly ListRepositoryInterface $listRepository,
    ) {}

    /**
     * Add a list.
     */
    public function setData(
        int $projectId,
        string $name,
        string $category,
    ): void {
        $this->message = '';
        $this->listAdded = false;

        if (!$projectId) {
            $this->message = 'Please select a valid project.';
            return;
        }
        $projectId = new ProjectId($projectId);
        try {
            $project = $this->projectRepository->getById($projectId);
        } catch (ProjectNotFoundException) {
            $this->message = 'Please select a valid project.';
            return;
        }

        if (!mb_trim($name)) {
            $this->message = 'Please enter a list name.';
            return;
        }

        $currentMaxPositionInProject = 0;
        foreach ($this->listRepository->getByProject($project->id) as $list) {
            $currentMaxPositionInProject = max(
                $currentMaxPositionInProject,
                $list->positionInProject,
            );
        }

        $list = new TaskList(
            new ListId(),
            $project->id,
            $name,
            $category,
            $currentMaxPositionInProject + 1,
            true,
        );
        $this->listRepository->save($list);

        $this->listAdded = true;
    }
}
