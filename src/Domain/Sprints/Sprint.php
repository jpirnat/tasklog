<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\Sprints;

use DateTimeImmutable;

final class Sprint
{
    private(set) readonly SprintId $id;
    public DateTimeImmutable $begin;
    public DateTimeImmutable $end;
    public string $notesBefore;
    public string $notesAfter;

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
