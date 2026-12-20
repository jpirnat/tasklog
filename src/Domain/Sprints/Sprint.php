<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\Sprints;

use DateTimeImmutable;

final class Sprint
{
    private(set) readonly SprintId $id;
    public DateTimeImmutable $begin;
    public DateTimeImmutable $end;
    public string $notesBeforeMd;
    public string $notesAfterMd;

    public function __construct(
        SprintId $id,
        DateTimeImmutable $begin,
        DateTimeImmutable $end,
        string $notesBeforeMd,
        string $notesAfterMd,
    ) {
        $this->id = $id;
        $this->begin = $begin;
        $this->end = $end;
        $this->notesBeforeMd = $notesBeforeMd;
        $this->notesAfterMd = $notesAfterMd;
    }

    public string $beginValue {
        get => $this->begin->format('Y-m-d');
    }

    public string $beginText {
        get => $this->begin->format('F j, Y');
    }

    public string $endValue {
        get => $this->end->format('Y-m-d');
    }

    public string $endText {
        get => $this->end->format('F j, Y');
    }

    public bool $isAvailable {
        get => new DateTimeImmutable('today') <= $this->end;
    }

    public bool $isCurrent {
        get {
            $today = new DateTimeImmutable('today');
            return $this->begin <= $today && $today <= $this->end;
        }
    }
}
