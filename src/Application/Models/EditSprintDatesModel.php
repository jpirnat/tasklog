<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use DateMalformedStringException;
use DateTimeImmutable;
use Jp\Tasklog\Domain\Sprints\SprintId;
use Jp\Tasklog\Domain\Sprints\SprintNotFoundException;
use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;

final class EditSprintDatesModel
{
    private(set) string $message = '';
    private(set) bool $sprintEdited = false;

    public function __construct(
        private readonly SprintRepositoryInterface $sprintRepository,
    ) {}

    /**
     * Edit a sprint's dates.
     */
    public function setData(int $sprintId, string $begin, string $end): void
    {
        $this->message = '';
        $this->sprintEdited = false;

        if (!$sprintId) {
            $this->message = 'Please edit a valid sprint.';
            return;
        }
        $sprintId = new SprintId($sprintId);
        try {
            $sprint = $this->sprintRepository->getById($sprintId);
        } catch (SprintNotFoundException) {
            $this->message = 'Please edit a valid sprint.';
            return;
        }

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

        $sprint->begin = $begin;
        $sprint->end = $end;
        $this->sprintRepository->save($sprint);

        $this->sprintEdited = true;
    }
}
