<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\Lists;

use Jp\Tasklog\Domain\Projects\ProjectId;
use function max;
use function mb_substr;
use function mb_trim;

final class TaskList
{
    private(set) readonly ListId $id;
    private(set) readonly ProjectId $projectId;

    public string $name {
        set(string $name) => mb_substr(mb_trim($name), 0, 255);
    }

    public string $category {
        set(string $category) => mb_substr(mb_trim($category), 0, 255);
    }

    public int $positionInProject {
        set(int $positionInProject) => max(0, $positionInProject);
    }

    public bool $isActive;

    public function __construct(
        ListId $id,
        ProjectId $projectId,
        string $name,
        string $category,
        int $positionInProject,
        bool $isActive,
    ) {
        $this->id = $id;
        $this->projectId = $projectId;
        $this->name = $name;
        $this->category = $category;
        $this->positionInProject = $positionInProject;
        $this->isActive = $isActive;
    }
}
