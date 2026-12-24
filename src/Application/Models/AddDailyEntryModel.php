<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use DateMalformedStringException;
use DateTimeImmutable;
use Jp\Tasklog\Domain\DailyEntries\DailyEntry;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryId;
use Jp\Tasklog\Domain\DailyEntries\DailyEntryRepositoryInterface;

final class AddDailyEntryModel
{
    private(set) string $message = '';
    private(set) bool $entryAdded = false;

    public function __construct(
        private readonly DailyEntryRepositoryInterface $entryRepository,
    ) {}

    /**
     * Add a daily entry.
     */
    public function setData(
        string $date,
        string $project,
        string $category,
        string $description,
    ): void {
        $this->message = '';
        $this->entryAdded = false;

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

        if (!$description) {
            $this->message = 'Please enter an entry description.';
            return;
        }

        $entry = new DailyEntry(
            new DailyEntryId(),
            $date,
            null,
            null,
            $project,
            $category,
            $description,
        );
        $this->entryRepository->save($entry);

        $this->entryAdded = true;
    }
}
