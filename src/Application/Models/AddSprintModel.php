<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use DateMalformedStringException;
use DateTimeImmutable;
use Jp\Tasklog\Domain\Sprints\Sprint;
use Jp\Tasklog\Domain\Sprints\SprintId;
use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;

final class AddSprintModel
{
    private(set) string $message = '';
    private(set) bool $sprintAdded = false;

    public function __construct(
        private readonly SprintRepositoryInterface $sprintRepository,
    ) {}

    /**
     * Add a sprint.
     */
    public function setData(
        string $begin,
        string $end,
        string $notesBefore,
    ): void {
        $this->message = '';
        $this->sprintAdded = false;

        if (!$begin) {
            $this->message = 'Please enter a begin date.';
            return;
        }
        try {
            $begin = new DateTimeImmutable($begin);
        } catch (DateMalformedStringException) {
            $this->message = 'Please enter a valid begin date.';
            return;
        }

        if (!$end) {
            $this->message = 'Please enter an end date.';
            return;
        }
        try {
            $end = new DateTimeImmutable($end);
        } catch (DateMalformedStringException) {
            $this->message = 'Please enter a valid end date.';
            return;
        }

        $sprint = new Sprint(
            new SprintId(),
            $begin,
            $end,
            $notesBefore,
            '',
        );

        $this->sprintRepository->save($sprint);

        $this->sprintAdded = true;
    }
}
