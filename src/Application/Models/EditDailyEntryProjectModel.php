<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\DailyEntries\DailyEntryId;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryNotFoundException;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryRepositoryInterface;

final class EditDailyEntryProjectModel
{
    private(set) string $message = '';
    private(set) bool $entryEdited = false;

    public function __construct(
        private readonly DailyEntryRepositoryInterface $entryRepository,
    ) {}

    /**
     * Edit a daily entry's project.
     */
    public function setData(int $entryId, string $project): void
    {
        $this->message = '';
        $this->entryEdited = false;

        if (!$entryId) {
            $this->message = 'Please edit a valid entry.';
            return;
        }
        $entryId = new DailyEntryId($entryId);
        try {
            $entry = $this->entryRepository->getById($entryId);
        } catch (DailyEntryNotFoundException) {
            $this->message = 'Please edit a valid entry.';
            return;
        }

        $entry->project = $project;
        $this->entryRepository->save($entry);

        $this->entryEdited = true;
    }
}
