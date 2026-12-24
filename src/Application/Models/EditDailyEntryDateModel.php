<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use DateMalformedStringException;
use DateTimeImmutable;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryId;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryNotFoundException;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryRepositoryInterface;

final class EditDailyEntryDateModel
{
    private(set) string $message = '';
    private(set) bool $entryEdited = false;

    public function __construct(
        private readonly DailyEntryRepositoryInterface $entryRepository,
    ) {}

    /**
     * Edit a daily entry's date.
     */
    public function setData(int $entryId, string $date): void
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

        if (!$date) {
            $this->message = 'Please enter a date.';
            return;
        }
        try {
            $date = new DateTimeImmutable($date);
        } catch (DateMalformedStringException) {
            $this->message = 'Please enter a valid begin date.';
            return;
        }

        $entry->date = $date;
        $this->entryRepository->save($entry);

        $this->entryEdited = true;
    }
}
