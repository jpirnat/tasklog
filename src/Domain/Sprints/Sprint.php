<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\Sprints;

use DateTimeImmutable;

final class Sprint
{
    private(set) readonly SprintId $id;
    private(set) DateTimeImmutable $begin;
    private(set) DateTimeImmutable $end;
    private(set) string $notesBefore;
    private(set) string $notesAfter;

    public function __construct(
        SprintId $id,
        DateTimeImmutable $begin,
        DateTimeImmutable $end,
        string $notesBefore,
        string $notesAfter,
    ) {
        $this->id = $id;
        $this->begin = $begin;
        $this->end = $end;
        $this->notesBefore = $notesBefore;
        $this->notesAfter = $notesAfter;
    }
}
