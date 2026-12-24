<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\DailyEntries\DailyEntryId;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryNotFoundException;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryRepositoryInterface;

final class EditDailyEntryDescriptionModel
{
    private(set) string $message = '';
    private(set) bool $entryEdited = false;

    public function __construct(
        private readonly DailyEntryRepositoryInterface $entryRepository,
    ) {}

    /**
     * Edit a daily entry's description.
     */
    public function setData(int $entryId, string $description): void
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

        if (!$description) {
            $this->message = 'Please enter an entry description.';
            return;
        }

        $entry->description = $description;
        $this->entryRepository->save($entry);

        $this->entryEdited = true;
    }
}
