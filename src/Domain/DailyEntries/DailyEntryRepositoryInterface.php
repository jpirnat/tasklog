<?php
declare(strict_types=1);

namespace Jp\Tasklog\Domain\DailyEntries;

interface DailyEntryRepositoryInterface
{
    /**
     * Get a daily entry by its id.
     *
     * @throws DailyEntryNotFoundException if no daily entry exists with this id.
     */
    public function getById(DailyEntryId $entryId): DailyEntry;

    /**
     * Get all daily entries.
     *
     * @return DailyEntry[] Indexed by id. Ordered by date desc.
     */
    public function getAll(): array;

    /**
     * Save a daily entry.
     */
    public function save(DailyEntry $entry): void;
}
