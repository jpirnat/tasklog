<?php
declare(strict_types=1);

namespace Jp\Tasklog\Application\Models;

use Jp\Tasklog\Domain\DailyEntries\DailyEntryRepositoryInterface;

final class DailyModel
{
    private(set) array $entries = [];

    public function __construct(
        private readonly DailyEntryRepositoryInterface $entryRepository,
    ) {}

    /**
     * Set data for the daily page.
     */
    public function setData(): void
    {
        $this->entries = [];

        $entries = $this->entryRepository->getAll();
        foreach ($entries as $entry) {
            $this->entries[] = [
                'id' => $entry->id->value,
                'dateValue' => $entry->date->format('Y-m-d'),
                'dateText' => $entry->date->format('F j, Y'),
                'project' => $entry->project,
                'category' => $entry->category,
                'description' => $entry->description,
            ];
        }
    }
}
