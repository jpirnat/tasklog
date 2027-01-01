<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\Projects;

use function max;
use function mb_substr;
use function mb_trim;

final class Project
{
    private(set) readonly ProjectId $id;

    public string $identifier {
        set(string $identifier) => mb_substr(mb_trim($identifier), 0, 255);
    }

    public string $name {
        set(string $name) => mb_substr(mb_trim($name), 0, 255);
    }

    public int $positionOnBoard {
        set(int $positionOnBoard) => max(0, $positionOnBoard);
    }

    public bool $isActive;

    public function __construct(
        ProjectId $id,
        string $identifier,
        string $name,
        int $positionOnBoard,
        bool $isActive,
    ) {
        $this->id = $id;
        $this->identifier = $identifier;
        $this->name = $name;
        $this->positionOnBoard = $positionOnBoard;
        $this->isActive = $isActive;
    }
}
