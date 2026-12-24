<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\Sprints\SprintId;
use Jp\Tasklog\Domain\Sprints\SprintNotFoundException;
use Jp\Tasklog\Domain\Sprints\SprintRepositoryInterface;

final class EditSprintNotesBeforeModel
{
    private(set) string $message = '';
    private(set) bool $sprintEdited = false;

    public function __construct(
        private readonly SprintRepositoryInterface $sprintRepository,
    ) {}

    /**
     * Edit a sprint's (before) notes.
     */
    public function setData(int $sprintId, string $notesBeforeMd): void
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

        $sprint->notesBeforeMd = $notesBeforeMd;
        $this->sprintRepository->save($sprint);

        $this->sprintEdited = true;
    }
}
